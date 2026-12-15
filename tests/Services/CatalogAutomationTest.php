<?php

use App\Core\Database;
use App\Core\Lang;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;
use App\Services\CartReminder;
use App\Services\MailService;
use App\Services\SupplierStockSync;
use Tests\TestCase;

class CatalogAutomationTest extends TestCase
{
    public function test_supplier_update_rolls_back_if_a_stock_changed_after_preview(): void
    {
        $product = $this->seedProduct();
        $first = $this->seedVariant($product, stockQty: 4);
        $second = $this->seedVariant($product, stockQty: 5);
        $db = Database::connection();
        $file = fopen('php://temp', 'w+b');
        fwrite($file, "variant_id,stock\n$first,0\n$second,10\n");
        rewind($file);
        $preview = SupplierStockSync::preview($db, $file);
        fclose($file);

        $db->exec("UPDATE product_variants SET stock_qty = 3 WHERE id = $second");
        try {
            SupplierStockSync::apply($db, $preview);
            $this->fail('A stale stock snapshot must be rejected.');
        } catch (InvalidArgumentException $exception) {
            $this->assertStringContainsString('Le stock a changé', $exception->getMessage());
        }
        $this->assertSame(4, $db->query("SELECT stock_qty FROM product_variants WHERE id = $first")->fetchColumn());
        $preview[$second]['stock_qty'] = 3;
        $this->assertSame(2, SupplierStockSync::apply($db, $preview));
        $this->assertSame(0, $db->query("SELECT stock_qty FROM product_variants WHERE id = $first")->fetchColumn());
    }

    public function test_cart_reminder_uses_requested_language_and_only_sends_once(): void
    {
        $email = 'reminder@example.test';
        $user = User::create($email, 'pw', 'Grace', 'D');
        $cart = Cart::createForUser($user);
        $product = $this->seedProduct();
        CartItem::create($cart, $product, null, 1);
        $db = Database::connection();
        $this->assertSame([], CartReminder::candidates());
        $db->exec("UPDATE carts SET reminder_requested_at = DATE_SUB(NOW(), INTERVAL 25 HOUR), reminder_language = 'fr' WHERE id = $cart");
        $this->assertSame('fr', CartReminder::candidates()[0]['reminder_language']);

        $mailer = $this->createMock(MailService::class);
        $mailer->expects($this->once())->method('sendCartReminder')->with($email)->willReturnCallback(function (): bool {
            $this->assertSame('fr', Lang::current());
            return true;
        });
        MailService::setFactoryForTests(static fn () => $mailer);
        Lang::set('en');
        try {
            $this->assertTrue(CartReminder::send($cart));
            $this->assertSame('en', Lang::current());
            $this->assertNull(CartReminder::send($cart));
        } finally {
            MailService::setFactoryForTests(null);
        }
    }
}
