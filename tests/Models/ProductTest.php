<?php

use App\Core\Database;
use App\Models\Product;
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

    public function test_related_returns_other_products_in_same_category_excluding_current(): void
    {
        $categoryId = $this->seedCategory();
        $current = $this->seedProduct($categoryId, 'current-product');
        $sibling = $this->seedProduct($categoryId, 'sibling-product');
        $otherCategoryProduct = $this->seedProduct($this->seedCategory('Other', 'other'), 'other-category-product');

        $related = Product::related($categoryId, $current, 4);

        $relatedIds = array_column($related, 'id');
        $this->assertContains($sibling, $relatedIds);
        $this->assertNotContains($current, $relatedIds);
        $this->assertNotContains($otherCategoryProduct, $relatedIds);
    }

    public function test_related_respects_limit(): void
    {
        $categoryId = $this->seedCategory();
        $current = $this->seedProduct($categoryId, 'current-product');
        for ($i = 0; $i < 5; $i++) {
            $this->seedProduct($categoryId, "sibling-{$i}");
        }

        $related = Product::related($categoryId, $current, 3);

        $this->assertCount(3, $related);
    }
}
