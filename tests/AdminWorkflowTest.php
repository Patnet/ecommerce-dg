<?php

use App\Core\{Csrf, Database, Request, Router};
use App\Models\{AdminNotifications, Cart, Order, OrderItem, User};
use App\Services\AdminOrderService;
use Tests\TestCase;

final class AdminWorkflowTest extends TestCase
{
    public function test_delivery_requires_shipment_and_is_final(): void
    {
        $user = User::create('orders@example.test', 'correct-password', 'Grace', 'D');
        $id = Order::create($user, Cart::createForUser($user), 1720);
        $product = $this->seedProduct();
        OrderItem::create($id, $product, $this->seedVariant($product), 2, 860);
        self::assertFalse(AdminOrderService::ship($id, 'Royal Mail', 'ABC'));
        Order::updateStatus(Database::connection(), $id, 'paid');
        self::assertFalse(AdminOrderService::deliver($id));
        self::assertStringContainsString('2 × ', AdminNotifications::forRole('orders')['items'][0]['name']);
        self::assertTrue(AdminOrderService::ship($id, 'Royal Mail', 'ABC'));
        self::assertSame(0, AdminNotifications::forRole('orders')['count']);
        self::assertTrue(AdminOrderService::deliver($id));
        self::assertNotNull(Order::findForUser($id, $user)['delivered_at']);
        self::assertFalse(AdminOrderService::deliver($id));
        self::assertFalse(AdminOrderService::ship($id, 'Royal Mail', 'DEF'));
    }

    public function test_profile_changes_require_password_and_keep_role(): void
    {
        if (config('app.env') !== 'local') self::markTestSkipped('Local administration only');
        $server = $_SERVER;
        try {
            $_SERVER['HTTP_HOST'] = 'localhost';
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
            $_SERVER['REQUEST_URI'] = '/admin/profil';
            $router = new Router();
            require __DIR__ . '/../app/admin/routes.php';
            $db = Database::connection();
            $db->prepare("INSERT INTO admin_users (name,email,password_hash,role) VALUES ('Test','old@example.test',?,'orders')")
                ->execute([password_hash('original-password', PASSWORD_DEFAULT)]);
            $token = Csrf::token();
            $_SESSION += ['admin_id' => $db->lastInsertId(), 'admin_version' => 1, 'admin_mfa' => true];
            $body = ['name'=>'Camille', 'email'=>'new@example.test', 'role'=>'owner',
                'new_password'=>'changed-password', 'confirmation'=>'changed-password'];
            $post = fn () => Request::fromArray('POST', '/admin/profil', [], $body);
            self::assertSame(419, $router->dispatch($post())->status());
            $body['csrf_token'] = $token;
            $body['current_password'] = 'wrong';
            $router->dispatch(Request::fromArray('POST', '/admin/profil', [], $body));
            self::assertSame('old@example.test', $db->query('SELECT email FROM admin_users')->fetchColumn());
            unset($body['new_password'], $body['confirmation']);
            $body['current_password'] = 'original-password';
            $body['action'] = 'profile';
            self::assertSame(303, $router->dispatch(Request::fromArray('POST', '/admin/profil', [], $body))->status());
            $admin = $db->query('SELECT * FROM admin_users')->fetch();
            self::assertSame('new@example.test', $admin['email']);
            self::assertSame('orders', $admin['role']);
            self::assertTrue(password_verify('original-password', $admin['password_hash']));
            $password = ['action'=>'password', 'csrf_token'=>$token, 'current_password'=>'original-password',
                'new_password'=>'changed-password', 'confirmation'=>'changed-password'];
            $router->dispatch(Request::fromArray('POST', '/admin/profil', [], $password));
            $admin = $db->query('SELECT * FROM admin_users')->fetch();
            self::assertTrue(password_verify('changed-password', $admin['password_hash']));
            self::assertSame('new@example.test', $admin['email']);
            $db->exec("UPDATE admin_users SET avatar='test-photo'");
            self::assertSame('test-photo', $router->dispatch(Request::fromArray('GET', '/admin/profil/photo'))->body());
            $router->dispatch(Request::fromArray('POST', '/admin/profil', [], ['action'=>'photo','csrf_token'=>$token]));
            self::assertSame('test-photo', $db->query('SELECT avatar FROM admin_users')->fetchColumn());
            $router->dispatch(Request::fromArray('POST', '/admin/profil', [], ['action'=>'remove_photo','csrf_token'=>$token]));
            self::assertNull($db->query('SELECT avatar FROM admin_users')->fetchColumn());
            \App\Models\AdminLoginHistory::record((int) $admin['id'], ['HTTP_USER_AGENT'=>'Macintosh Chrome/1']);
            self::assertCount(1, \App\Models\AdminLoginHistory::forAdmin((int) $admin['id']));
            self::assertSame([], \App\Models\AdminLoginHistory::forAdmin((int) $admin['id'] + 1));
            self::assertSame(3, $_SESSION['admin_version']);
            self::assertStringContainsString('Camille', $router->dispatch(Request::fromArray('GET', '/admin/profil'))->body());
        } finally {
            $_SERVER = $server;
        }
    }

    public function test_help_guide_requires_login_and_returns_pdf(): void
    {
        if (config('app.env') !== 'local') self::markTestSkipped('Local administration only');
        $server = $_SERVER;
        try {
            $_SERVER['HTTP_HOST'] = 'localhost';
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
            $_SERVER['REQUEST_URI'] = '/admin/aide';
            $router = new Router();
            require __DIR__ . '/../app/admin/routes.php';
            self::assertSame(302, $router->dispatch(Request::fromArray('GET', '/admin/aide'))->status());
            $db = Database::connection();
            $db->prepare("INSERT INTO admin_users (name,email,password_hash,role) VALUES ('Test','guide@example.test',?,'owner')")
                ->execute([password_hash('password', PASSWORD_DEFAULT)]);
            $_SESSION += ['admin_id' => $db->lastInsertId(), 'admin_version' => 1, 'admin_mfa' => true];
            $response = $router->dispatch(Request::fromArray('GET', '/admin/aide'));
            self::assertSame(200, $response->status());
            self::assertSame('application/pdf', $response->header('Content-Type'));
            self::assertStringStartsWith('%PDF-', $response->body());
        } finally {
            $_SERVER = $server;
        }
    }
}
