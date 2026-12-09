<?php

use App\Core\Database;
use App\Models\ProductVariant;
use Tests\TestCase;

class ProductTest extends TestCase
{
    public function test_decrement_stock_fails_when_insufficient(): void
    {
        $variantId = $this->seedVariant(stockQty: 1);
        $pdo = Database::connection();

        $this->assertTrue(ProductVariant::decrementStock($pdo, $variantId, 1));
        $this->assertFalse(ProductVariant::decrementStock($pdo, $variantId, 1));
    }
}
