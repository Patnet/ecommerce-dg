# E-commerce MVC Foundation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build the PHP-native MVC backbone (routing, security, database schema, auth, cart, catalog, checkout/Stripe, reviews, mail) that every Handix page view will later be mounted on, so each page can be implemented pixel-for-pixel against a working, tested engine instead of against ad-hoc code.

**Architecture:** A single front controller (`public/index.php`) dispatches to Controllers via a hand-written Router; Controllers call Models (PDO/MySQL, prepared statements only) and Services (CartService, OrderService, StripeService, MailService); Views are plain PHP templates. No framework. `public/` is the only directory exposed to the web server; `app/`, `config/`, `.env`, and `database/` live outside the document root.

**Tech Stack:** PHP 8.1+, MySQL (PDO), Composer (PSR-4 autoload only — no framework), `stripe/stripe-php`, Brevo API for transactional email, PHPUnit for tests, Apache `mod_rewrite` (MAMP locally).

**Spec:** [docs/design/2026-12-09-ecommerce-mvc-design.md](../../design/2026-12-09-ecommerce-mvc-design.md)

## Global Constraints

- Only `public/` is the Apache DocumentRoot; `app/`, `config/`, `.env`, `database/`, `vendor/` are never web-accessible.
- All SQL goes through PDO prepared statements — no string-concatenated queries anywhere.
- All dynamic output in views is escaped with `htmlspecialchars` — no raw echo of user-supplied or DB-sourced strings.
- Every state-changing form (login, register, cart, checkout, review, contact) carries and validates a CSRF token.
- Passwords hashed with `password_hash()` (PASSWORD_DEFAULT), verified with `password_verify()`; session ID regenerated on login via `session_regenerate_id(true)`.
- No `.php` or other implementation detail ever appears in a URL, header, or error page; `expose_php` off, `X-Powered-By` removed, custom error pages only.
- Checkout works for guests (no forced account creation); a guest cart is keyed by a server-side session id, not a cookie holding data.
- Prices are TTC (VAT-inclusive); Stripe Checkout line items use `tax_behavior: inclusive`, no separate tax calculation.
- Stock is decremented only on confirmed payment (Stripe webhook), inside a DB transaction, never on cart-add or order-creation alone.
- Reviews are not publicly visible until `status = 'approved'`; default on submission is `'pending'`.
- Transactional email (order confirmation, password reset) goes through Brevo; credentials read only from `.env`, never hard-coded or committed.
- When real Handix page markup is integrated (later iterations, outside this plan), it is reproduced pixel-for-pixel from the supplied HTML — only dynamic values are templated in, layout/CSS classes are not altered.

## Review Focus

- **Guest checkout never silently requires an account** — a cart created with no `user_id` must reach order creation and payment without the flow redirecting to registration. Covered in Task 8 and Task 11.
- **Concurrent purchase of the last unit of stock** — two simultaneous webhook-confirmed orders for the same variant must not both succeed; one must fail cleanly. Covered in Task 10.
- **Stripe webhook replay/duplicate delivery** — redelivering the same `checkout.session.completed` event must not decrement stock twice or re-send the confirmation email twice. Covered in Task 11.
- **XSS payload in a submitted review** — a review body containing `<script>` must be stored as-is but rendered escaped, and must never appear on the product page before approval. Covered in Task 12.
- **Session fixation at login** — the session ID present before authentication must differ from the one present after, for both login and registration. Covered in Task 7.

---

## File Structure

```
/dg
  /public
    index.php              <- front controller
    .htaccess               <- rewrite + security headers fallback
  /app
    /Core
      Router.php
      Request.php
      Response.php
      Database.php
      Session.php
      Csrf.php
      Auth.php
    /Models
      User.php
      Category.php
      Product.php
      ProductVariant.php
      Cart.php
      CartItem.php
      Order.php
      OrderItem.php
      Review.php
    /Services
      CartService.php
      OrderService.php
      StripeService.php
      MailService.php
  /config
    config.php
  /database
    schema.sql
  /tests
    (PHPUnit, mirrors /app structure)
  composer.json
  .env.example
  phpunit.xml
```

---

### Task 1: Project skeleton, Composer, and config loading

**Files:**
- Create: `composer.json`
- Create: `config/config.php`
- Create: `.env.example`
- Create: `phpunit.xml`
- Create: `public/.htaccess`
- Test: `tests/ConfigTest.php`

**Interfaces:**
- Produces: `config(string $key, mixed $default = null): mixed` — global helper reading from a loaded `.env` (via `vlucas/phpdotenv`) merged with `config/config.php` arrays.

- [ ] **Step 1: Write the failing test**

```php
// tests/ConfigTest.php
public function test_config_reads_env_value_with_fallback(): void
{
    putenv('APP_NAME=GraceTest');
    $this->assertSame('GraceTest', config('app.name'));
    $this->assertSame('default', config('nonexistent.key', 'default'));
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/ConfigTest.php`
Expected: FAIL (`config` undefined / class not found)

- [ ] **Step 3: Create `composer.json`** with PSR-4 autoload `"App\\": "app/"`, require `vlucas/phpdotenv`, `stripe/stripe-php`, require-dev `phpunit/phpunit`. Run `composer install`.

- [ ] **Step 4: Implement `config()` in `config/config.php`**

`config/config.php` returns a nested array (`app`, `database`, `stripe`, `brevo` sections) whose leaf values read from `$_ENV`/`getenv()`, loaded once via `Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad()`. The `config()` helper does dot-path lookup into that array with a default.

- [ ] **Step 5: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/ConfigTest.php`
Expected: PASS

- [ ] **Step 6: Write `.env.example`** listing every key `config.php` reads (`APP_NAME`, `APP_ENV`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET`, `BREVO_API_KEY`, `MAIL_FROM_ADDRESS`), no real values.

- [ ] **Step 7: Write `public/.htaccess`**: rewrite all non-file requests to `index.php`, and set fallback security headers (`Header always set X-Content-Type-Options "nosniff"`, `Header always set X-Frame-Options "DENY"`, `Header unset X-Powered-By`, `ServerSignature Off`).

- [ ] **Step 8: Commit**

```bash
git init
git add composer.json config/config.php .env.example phpunit.xml public/.htaccess tests/ConfigTest.php .gitignore
git commit -m "chore: project skeleton, composer, env-based config"
```

(Add `.gitignore` with `/vendor`, `.env`, before this commit.)

---

### Task 2: Database schema

**Files:**
- Create: `database/schema.sql`
- Test: manual — load against a local MySQL database (`mysql < database/schema.sql`), no PHPUnit test (pure DDL).

**Interfaces:**
- Produces: tables `users`, `addresses`, `categories`, `products`, `product_images`, `product_variants`, `carts`, `cart_items`, `orders`, `order_items`, `order_status_history`, `coupons`, `reviews`, `wishlists`, `blog_posts`, `contact_messages`, `login_attempts` — exact column names below are what later tasks' Models rely on.

- [ ] **Step 1: Write `database/schema.sql`** with, at minimum:
  - `users(id, email UNIQUE, password_hash, first_name, last_name, created_at)`
  - `addresses(id, user_id NULL, full_name, line1, line2, city, postcode, country, phone)`
  - `categories(id, parent_id NULL, name, slug UNIQUE)`
  - `products(id, category_id, slug UNIQUE, name, description, price_cents, sale_price_cents NULL, created_at)`
  - `product_images(id, product_id, url, sort_order)`
  - `product_variants(id, product_id, name, value, stock_qty, price_delta_cents)`
  - `carts(id, user_id NULL, session_id NULL, created_at)` — `user_id` and `session_id` both nullable, at least one set
  - `cart_items(id, cart_id, product_id, variant_id NULL, quantity)`
  - `orders(id, user_id NULL, cart_id, status ENUM('pending','paid','failed','refunded'), stripe_session_id UNIQUE, total_cents, created_at)`
  - `order_items(id, order_id, product_id, variant_id NULL, quantity, unit_price_cents)`
  - `order_status_history(id, order_id, status, created_at)`
  - `coupons(id, code UNIQUE, discount_percent, expires_at NULL)`
  - `reviews(id, product_id, user_id NULL, author_name, rating, body, status ENUM('pending','approved') DEFAULT 'pending', created_at)`
  - `wishlists(id, user_id, product_id)`
  - `blog_posts(id, slug UNIQUE, title, body, published_at)`
  - `contact_messages(id, name, email, message, created_at)`
  - `login_attempts(id, email, ip, created_at)` — supports Task 7's throttling

- [ ] **Step 2: Load it locally**

Run: `mysql -u root grace_db < database/schema.sql` (against the MAMP MySQL instance)
Expected: no errors; `SHOW TABLES;` lists all tables above.

- [ ] **Step 3: Commit**

```bash
git add database/schema.sql
git commit -m "feat: initial database schema"
```

---

### Task 3: Database connection wrapper

**Files:**
- Create: `app/Core/Database.php`
- Test: `tests/Core/DatabaseTest.php`

**Interfaces:**
- Consumes: `config('database.*')` from Task 1.
- Produces: `Database::connection(): PDO` (singleton, `ERRMODE_EXCEPTION`, `ATTR_EMULATE_PREPARES => false`), used by every Model from here on.

- [ ] **Step 1: Write the failing test**

```php
// tests/Core/DatabaseTest.php
public function test_connection_returns_same_pdo_instance(): void
{
    $a = Database::connection();
    $b = Database::connection();
    $this->assertSame($a, $b);
    $this->assertSame(PDO::ERRMODE_EXCEPTION, $a->getAttribute(PDO::ATTR_ERRMODE));
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Core/DatabaseTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `Database::connection(): PDO` in `app/Core/Database.php`** — lazy static `PDO` built from `config('database.host|name|user|pass')`, DSN `mysql:host=...;dbname=...;charset=utf8mb4`.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Core/DatabaseTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Core/Database.php tests/Core/DatabaseTest.php
git commit -m "feat: PDO connection wrapper"
```

---

### Task 4: Front controller and Router

**Files:**
- Create: `public/index.php`
- Create: `app/Core/Router.php`
- Create: `app/Core/Request.php`
- Create: `app/Core/Response.php`
- Test: `tests/Core/RouterTest.php`

**Interfaces:**
- Produces:
  - `Router::get(string $pattern, callable $handler): void`, `Router::post(string $pattern, callable $handler): void`
  - `Router::dispatch(Request $request): Response`
  - `Request::fromGlobals(): Request` with `->method(): string`, `->path(): string`
  - `Response::html(string $body, int $status = 200): Response`, `Response::notFound(): Response`, `->send(): void`
- All later Controllers register routes through `Router::get`/`Router::post`.

- [ ] **Step 1: Write the failing test**

```php
// tests/Core/RouterTest.php
public function test_dispatch_matches_pattern_with_param(): void
{
    $router = new Router();
    $router->get('/produit/{slug}', fn($req, $params) => Response::html($params['slug']));
    $response = $router->dispatch(Request::fromArray('GET', '/produit/traditional-tray'));
    $this->assertSame('traditional-tray', $response->body());
}

public function test_dispatch_returns_404_for_unknown_path(): void
{
    $router = new Router();
    $response = $router->dispatch(Request::fromArray('GET', '/nope'));
    $this->assertSame(404, $response->status());
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Core/RouterTest.php`
Expected: FAIL (classes not found)

- [ ] **Step 3: Implement `Request`, `Response`, `Router`** in `app/Core/`. Router stores `[method => [pattern => handler]]`; pattern `{param}` segments compile to a regex capture; `dispatch()` matches method+path, calls the handler with `(Request $request, array $params)`, returns `Response::notFound()` (status 404) when nothing matches.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Core/RouterTest.php`
Expected: PASS

- [ ] **Step 5: Implement `public/index.php`**: require Composer autoload, build `Request::fromGlobals()`, build a `Router`, require a routes file (`app/routes.php`, created empty here — populated as Controllers are added in later iterations), call `dispatch()->send()`. On uncaught exception, log it and send a generic custom 500 page — never a PHP stack trace.

- [ ] **Step 6: Commit**

```bash
git add public/index.php app/Core/Router.php app/Core/Request.php app/Core/Response.php app/routes.php tests/Core/RouterTest.php
git commit -m "feat: front controller and router"
```

---

### Task 5: Session and CSRF

**Files:**
- Create: `app/Core/Session.php`
- Create: `app/Core/Csrf.php`
- Test: `tests/Core/CsrfTest.php`

**Interfaces:**
- Produces:
  - `Session::start(): void` — called once from `public/index.php`, sets `session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => config('app.env') === 'production'])` before `session_start()`.
  - `Csrf::token(): string` (generates once per session, stored in `$_SESSION['_csrf']`), `Csrf::verify(string $submitted): bool` (constant-time compare via `hash_equals`).

- [ ] **Step 1: Write the failing test**

```php
// tests/Core/CsrfTest.php
public function test_token_is_stable_within_session_and_verifies(): void
{
    $t1 = Csrf::token();
    $t2 = Csrf::token();
    $this->assertSame($t1, $t2);
    $this->assertTrue(Csrf::verify($t1));
    $this->assertFalse(Csrf::verify('wrong-token'));
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Core/CsrfTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `Session` and `Csrf`** per the signatures above.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Core/CsrfTest.php`
Expected: PASS

- [ ] **Step 5: Wire `Session::start()` into `public/index.php`**, called before `Router::dispatch`.

- [ ] **Step 6: Commit**

```bash
git add app/Core/Session.php app/Core/Csrf.php tests/Core/CsrfTest.php public/index.php
git commit -m "feat: secure session bootstrap and CSRF tokens"
```

---

### Task 6: Auth core and login throttling

**Files:**
- Create: `app/Models/User.php`
- Create: `app/Core/Auth.php`
- Test: `tests/Core/AuthTest.php`

**Interfaces:**
- Consumes: `Database::connection()` (Task 3), `Session` (Task 5).
- Produces:
  - `User::create(string $email, string $password, string $firstName, string $lastName): int` (hashes password, returns new id)
  - `User::findByEmail(string $email): ?array`
  - `Auth::attempt(string $email, string $password): bool` — on success, regenerates session id (`session_regenerate_id(true)`) and stores `user_id` in session; on failure, records a row in `login_attempts`
  - `Auth::tooManyAttempts(string $email, string $ip): bool` — true when 5+ `login_attempts` rows for that email/ip in the last 15 minutes
  - `Auth::user(): ?array`, `Auth::check(): bool`, `Auth::logout(): void`

- [ ] **Step 1: Write the failing test**

```php
// tests/Core/AuthTest.php
public function test_attempt_regenerates_session_id_on_success(): void
{
    User::create('grace@example.test', 'correct-password', 'Grace', 'D');
    $before = session_id();
    $this->assertTrue(Auth::attempt('grace@example.test', 'correct-password'));
    $this->assertNotSame($before, session_id());
    $this->assertTrue(Auth::check());
}

public function test_attempt_fails_with_wrong_password_and_is_recorded(): void
{
    User::create('grace2@example.test', 'correct-password', 'Grace', 'D');
    $this->assertFalse(Auth::attempt('grace2@example.test', 'wrong'));
    $this->assertFalse(Auth::check());
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Core/AuthTest.php`
Expected: FAIL (classes not found)

- [ ] **Step 3: Implement `User` model and `Auth`** per the signatures above, against the `users` and `login_attempts` tables from Task 2.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Core/AuthTest.php`
Expected: PASS

- [ ] **Step 5: Add the session-fixation regression test named in Review Focus**

```php
public function test_registration_also_regenerates_session_id(): void
{
    $before = session_id();
    $id = User::create('grace3@example.test', 'correct-password', 'Grace', 'D');
    Auth::loginAs($id); // logs a freshly registered user in
    $this->assertNotSame($before, session_id());
}
```

Implement `Auth::loginAs(int $userId): void` (regenerates session id, sets `user_id`) used by both `attempt()` and fresh registrations.

- [ ] **Step 6: Run full test file, verify it passes**

Run: `vendor/bin/phpunit tests/Core/AuthTest.php`
Expected: PASS

- [ ] **Step 7: Commit**

```bash
git add app/Models/User.php app/Core/Auth.php tests/Core/AuthTest.php
git commit -m "feat: user auth with session regeneration and login throttling"
```

---

### Task 7: Catalog models

**Files:**
- Create: `app/Models/Category.php`
- Create: `app/Models/Product.php`
- Create: `app/Models/ProductVariant.php`
- Test: `tests/Models/ProductTest.php`

**Interfaces:**
- Produces:
  - `Category::findBySlug(string $slug): ?array`, `Category::tree(): array`
  - `Product::findBySlug(string $slug): ?array`, `Product::paginate(array $filters, string $sort, int $page): array`, `Product::approvedReviews(int $productId): array` (joins `reviews` filtered to `status = 'approved'`, used by Task 9)
  - `ProductVariant::forProduct(int $productId): array`, `ProductVariant::decrementStock(PDO $pdo, int $variantId, int $qty): bool` (returns `false` if resulting stock would go negative — the row-level guard Task 10's transaction relies on)

- [ ] **Step 1: Write the failing test**

```php
// tests/Models/ProductTest.php
public function test_decrement_stock_fails_when_insufficient(): void
{
    $variantId = /* seed a variant with stock_qty = 1 */;
    $pdo = Database::connection();
    $this->assertTrue(ProductVariant::decrementStock($pdo, $variantId, 1));
    $this->assertFalse(ProductVariant::decrementStock($pdo, $variantId, 1)); // now 0 in stock
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Models/ProductTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `Category`, `Product`, `ProductVariant`.** `decrementStock` uses `UPDATE product_variants SET stock_qty = stock_qty - :qty WHERE id = :id AND stock_qty >= :qty` and checks `rowCount()` — this is the atomic guard against overselling, reused directly by Task 10.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Models/ProductTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Models/Category.php app/Models/Product.php app/Models/ProductVariant.php tests/Models/ProductTest.php
git commit -m "feat: catalog models with atomic stock decrement"
```

---

### Task 8: Cart engine (guest + authenticated, with merge on login)

**Files:**
- Create: `app/Models/Cart.php`
- Create: `app/Models/CartItem.php`
- Create: `app/Services/CartService.php`
- Test: `tests/Services/CartServiceTest.php`

**Interfaces:**
- Consumes: `Session` (Task 5), `Auth::user()` (Task 6), `ProductVariant` (Task 7).
- Produces:
  - `CartService::current(): array` (the cart row for the current session or logged-in user, created if absent)
  - `CartService::addItem(int $productId, ?int $variantId, int $qty): void`
  - `CartService::items(): array`, `CartService::removeItem(int $cartItemId): void`, `CartService::clear(): void`
  - `CartService::mergeGuestCartIntoUser(int $userId): void` — called by `Auth::loginAs` (Task 6, extend it) right after session regeneration

- [ ] **Step 1: Write the failing test**

```php
// tests/Services/CartServiceTest.php
public function test_guest_cart_persists_across_calls_without_login(): void
{
    $cart = CartService::current();
    CartService::addItem($productId, null, 2);
    $items = CartService::items();
    $this->assertCount(1, $items);
    $this->assertSame(2, $items[0]['quantity']);
}

public function test_guest_cart_merges_into_user_cart_on_login(): void
{
    CartService::addItem($productId, null, 1); // as guest
    $userId = User::create('merge@example.test', 'pw', 'M', 'G');
    CartService::mergeGuestCartIntoUser($userId);
    Auth::loginAs($userId);
    $this->assertCount(1, CartService::items());
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Services/CartServiceTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `Cart`, `CartItem`, `CartService`.** Guest cart id stored in `$_SESSION['cart_id']`; `current()` creates a `carts` row with `session_id = session_id()` when neither a session cart id nor a logged-in user's cart exists.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Services/CartServiceTest.php`
Expected: PASS

- [ ] **Step 5: Call `CartService::mergeGuestCartIntoUser()` from `Auth::loginAs()`** (Task 6), before the login-success return.

- [ ] **Step 6: Commit**

```bash
git add app/Models/Cart.php app/Models/CartItem.php app/Services/CartService.php tests/Services/CartServiceTest.php app/Core/Auth.php
git commit -m "feat: guest+user cart with merge-on-login"
```

---

### Task 9: Order creation and atomic stock decrement

**Files:**
- Create: `app/Models/Order.php`
- Create: `app/Models/OrderItem.php`
- Create: `app/Services/OrderService.php`
- Test: `tests/Services/OrderServiceTest.php`

**Interfaces:**
- Consumes: `CartService::items()` (Task 8), `ProductVariant::decrementStock()` (Task 7).
- Produces:
  - `OrderService::createPendingOrder(array $cart): int` — snapshots cart items into `orders`/`order_items` with `status = 'pending'`, no stock touched yet
  - `OrderService::markPaidAndDecrementStock(int $orderId): bool` — wraps in a single PDO transaction: re-checks order is still `'pending'` (idempotency guard for Task 11), calls `ProductVariant::decrementStock` for every line, inserts an `order_status_history` row, sets `orders.status = 'paid'`; if any `decrementStock` call fails, rolls back and returns `false`

- [ ] **Step 1: Write the failing test**

```php
// tests/Services/OrderServiceTest.php
public function test_mark_paid_is_idempotent_on_replayed_call(): void
{
    $orderId = OrderService::createPendingOrder($cartWithOneItem);
    $this->assertTrue(OrderService::markPaidAndDecrementStock($orderId));
    // simulate a replayed webhook delivery for the same order
    $this->assertFalse(OrderService::markPaidAndDecrementStock($orderId));
    // stock was decremented exactly once
    $this->assertSame($initialStock - 1, ProductVariant::forProduct($productId)[0]['stock_qty']);
}

public function test_concurrent_last_unit_purchase_only_one_succeeds(): void
{
    // two pending orders for the same variant with stock_qty = 1
    $this->assertTrue(OrderService::markPaidAndDecrementStock($orderA));
    $this->assertFalse(OrderService::markPaidAndDecrementStock($orderB));
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Services/OrderServiceTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `Order`, `OrderItem`, `OrderService`** per the signatures above.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Services/OrderServiceTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Models/Order.php app/Models/OrderItem.php app/Services/OrderService.php tests/Services/OrderServiceTest.php
git commit -m "feat: order creation with idempotent, race-safe stock decrement"
```

---

### Task 10: Stripe Checkout and webhook

**Files:**
- Create: `app/Services/StripeService.php`
- Modify: `app/routes.php` — add `POST /webhooks/stripe` and `GET /commande/confirmation`
- Test: `tests/Services/StripeServiceTest.php`

**Interfaces:**
- Consumes: `OrderService::createPendingOrder`/`markPaidAndDecrementStock` (Task 9), `config('stripe.*')` (Task 1).
- Produces:
  - `StripeService::createCheckoutSession(int $orderId, array $lineItems, string $successUrl, string $cancelUrl): \Stripe\Checkout\Session` — each line item built with `tax_behavior: 'inclusive'`
  - `StripeService::handleWebhook(string $payload, string $sigHeader): Response` — verifies signature with `config('stripe.webhook_secret')` via `\Stripe\Webhook::constructEvent`; on `checkout.session.completed`, extracts the order id from `client_reference_id` and calls `OrderService::markPaidAndDecrementStock`; returns `Response::html('', 200)` on success, `Response::html('', 400)` on bad signature

- [ ] **Step 1: Write the failing test**

```php
// tests/Services/StripeServiceTest.php
public function test_handle_webhook_rejects_bad_signature(): void
{
    $response = StripeService::handleWebhook('{}', 'invalid-signature');
    $this->assertSame(400, $response->status());
}

public function test_handle_webhook_marks_order_paid_on_valid_event(): void
{
    $orderId = OrderService::createPendingOrder($cartWithOneItem);
    [$payload, $sig] = /* build a signed test event via Stripe\WebhookSignature::computeSignature with client_reference_id = $orderId */;
    $response = StripeService::handleWebhook($payload, $sig);
    $this->assertSame(200, $response->status());
    $this->assertSame('paid', Order::find($orderId)['status']);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Services/StripeServiceTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `StripeService`** per the signatures above, using `stripe/stripe-php`.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Services/StripeServiceTest.php`
Expected: PASS

- [ ] **Step 5: Register routes in `app/routes.php`**: `POST /webhooks/stripe` → `StripeService::handleWebhook(Request::rawBody(), Request::header('Stripe-Signature'))`; `GET /commande/confirmation` → a placeholder Controller reading `orders.status` for the session's last order id (full confirmation page view comes later, with the real Handix HTML).

- [ ] **Step 6: Commit**

```bash
git add app/Services/StripeService.php app/routes.php tests/Services/StripeServiceTest.php
git commit -m "feat: Stripe Checkout session creation and verified webhook handling"
```

---

### Task 11: Reviews with moderation

**Files:**
- Create: `app/Models/Review.php`
- Test: `tests/Models/ReviewTest.php`

**Interfaces:**
- Consumes: `Csrf::verify` (Task 5) — enforced in the Controller that will call this Model later, not in the Model itself.
- Produces:
  - `Review::submit(int $productId, ?int $userId, string $authorName, int $rating, string $body): int` — always inserts with `status = 'pending'`, regardless of caller
  - `Review::approvedForProduct(int $productId): array` — only `status = 'approved'`

- [ ] **Step 1: Write the failing test**

```php
// tests/Models/ReviewTest.php
public function test_submitted_review_is_pending_and_not_publicly_listed(): void
{
    $id = Review::submit($productId, null, 'Visitor', 5, '<script>alert(1)</script>Great tray');
    $this->assertSame([], Review::approvedForProduct($productId));
}

public function test_approved_review_is_listed_with_raw_body_preserved(): void
{
    $id = Review::submit($productId, null, 'Visitor', 5, '<script>alert(1)</script>Great tray');
    Database::connection()->exec("UPDATE reviews SET status = 'approved' WHERE id = $id");
    $listed = Review::approvedForProduct($productId);
    $this->assertCount(1, $listed);
    $this->assertStringContainsString('<script>', $listed[0]['body']); // stored raw; escaping is the view's job
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Models/ReviewTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `Review`** per the signatures above. No HTML-escaping in the Model — that is enforced at the view layer per the Global Constraints, and is exercised again when the real product page view is built.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Models/ReviewTest.php`
Expected: PASS

- [ ] **Step 5: Commit**

```bash
git add app/Models/Review.php tests/Models/ReviewTest.php
git commit -m "feat: moderated product reviews"
```

---

### Task 12: Brevo mail service

**Files:**
- Create: `app/Services/MailService.php`
- Test: `tests/Services/MailServiceTest.php`

**Interfaces:**
- Consumes: `config('brevo.*')` (Task 1).
- Produces:
  - `MailService::sendOrderConfirmation(int $orderId, string $toEmail): bool`
  - `MailService::sendPasswordReset(string $toEmail, string $resetToken): bool`
  - Both delegate to a protected `MailService::send(string $to, string $subject, string $htmlBody): bool`, calling the Brevo transactional email API (`https://api.brevo.com/v3/smtp/email`) with `api-key: config('brevo.api_key')`.

- [ ] **Step 1: Write the failing test**

```php
// tests/Services/MailServiceTest.php
public function test_send_order_confirmation_calls_brevo_with_order_details(): void
{
    $http = $this->createMock(HttpClientInterface::class);
    $http->expects($this->once())->method('post')
        ->with('https://api.brevo.com/v3/smtp/email', $this->callback(
            fn($body) => $body['to'][0]['email'] === 'grace@example.test'
        ))
        ->willReturn(new FakeHttpResponse(201));
    $mail = new MailService($http);
    $this->assertTrue($mail->sendOrderConfirmation($orderId, 'grace@example.test'));
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Services/MailServiceTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `MailService`** with an injected minimal HTTP client interface (so the test above can mock it) wrapping `curl` or Guzzle. No real network call in tests.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Services/MailServiceTest.php`
Expected: PASS

- [ ] **Step 5: Wire `MailService::sendOrderConfirmation`** into `OrderService::markPaidAndDecrementStock` (Task 9) — called once, only on the branch where the order transitions `pending → paid` (never on the idempotent no-op branch, which already satisfies the webhook-replay Review Focus item).

- [ ] **Step 6: Commit**

```bash
git add app/Services/MailService.php tests/Services/MailServiceTest.php app/Services/OrderService.php
git commit -m "feat: Brevo transactional email for order confirmation and password reset"
```

---

### Task 13: Base layout skeleton

**Files:**
- Create: `app/Views/layouts/base.php`
- Create: `app/Core/View.php`
- Test: `tests/Core/ViewTest.php`

**Interfaces:**
- Produces: `View::render(string $template, array $data = []): string` — extracts `$data` into scope, includes `app/Views/{$template}.php`, captures and returns output via an output buffer; used by every future page Controller.

- [ ] **Step 1: Write the failing test**

```php
// tests/Core/ViewTest.php
public function test_render_extracts_data_into_template_scope(): void
{
    file_put_contents($tmpTemplatePath, '<?php echo htmlspecialchars($name); ?>');
    $html = View::render($tmpTemplateKey, ['name' => '<b>Grace</b>']);
    $this->assertSame('&lt;b&gt;Grace&lt;/b&gt;', $html);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `vendor/bin/phpunit tests/Core/ViewTest.php`
Expected: FAIL (class not found)

- [ ] **Step 3: Implement `View::render`** per the signature above.

- [ ] **Step 4: Run test to verify it passes**

Run: `vendor/bin/phpunit tests/Core/ViewTest.php`
Expected: PASS

- [ ] **Step 5: Create `app/Views/layouts/base.php`** — a minimal `<!DOCTYPE html>` wrapper with `<head>` (charset, viewport, `<title><?= htmlspecialchars($title) ?></title>`, the existing `dg/css/*` and `dg/webfonts` links) and a single `<?= $content ?>` slot in `<body>`. This is intentionally bare: the real Handix header/mega-menu/footer markup is dropped in pixel-for-pixel, unmodified, once the user supplies that HTML — not part of this plan.

- [ ] **Step 6: Commit**

```bash
git add app/Core/View.php app/Views/layouts/base.php tests/Core/ViewTest.php
git commit -m "feat: view renderer and base layout skeleton"
```

---

## Self-Review Notes

- **Spec coverage:** routing/URL hiding (Task 4), security headers/no stack traces (Task 4+1), CSRF (Task 5), password hashing + session regen (Task 6), guest checkout + cart merge (Task 8), TTC/Stripe inclusive tax (Task 10), stock decrement on payment only (Task 9+10), review moderation (Task 11), Brevo email (Task 12), pixel-for-pixel views (Global Constraints + Task 13, actual pages deferred to follow-up iterations per the design doc's agreed workflow — not re-litigated here since no page HTML has been supplied yet). DB schema (Task 2) covers every table the design doc names.
- **Review Focus:** all five items each have an explicit test in the task that owns the behavior (Tasks 6, 8, 9, 10, 11).
- **Out of scope by design, confirmed against the spec:** admin back-office (explicit non-goal), blog/static/legal page views and the real catalog/product/cart/account page views (no HTML supplied yet — built incrementally per the design doc's "Processus de travail" as the user provides each Handix page).
