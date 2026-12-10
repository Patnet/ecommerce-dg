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

    public function test_count_with_no_filters_counts_every_product(): void
    {
        $this->seedProduct(null, 'product-1');
        $this->seedProduct(null, 'product-2');

        $this->assertSame(2, Product::count());
    }

    public function test_count_respects_category_filter(): void
    {
        $categoryId = $this->seedCategory();
        $this->seedProduct($categoryId, 'in-category');
        $this->seedProduct($this->seedCategory('Other', 'other'), 'other-category');

        $this->assertSame(1, Product::count(['category_id' => $categoryId]));
    }

    public function test_paginate_sorts_by_price_ascending_and_descending(): void
    {
        $categoryId = $this->seedCategory();
        $this->seedProduct($categoryId, 'expensive', 2000);
        $this->seedProduct($categoryId, 'cheap', 500);

        $ascending = Product::paginate([], 'price_asc', 1, 10);
        $descending = Product::paginate([], 'price_desc', 1, 10);

        $this->assertSame('cheap', $ascending[0]['slug']);
        $this->assertSame('expensive', $descending[0]['slug']);
    }

    public function test_all_slugs_returns_every_product_slug(): void
    {
        $this->seedProduct(null, 'tray-one');
        $this->seedProduct(null, 'tray-two');

        $this->assertSame(['tray-one', 'tray-two'], Product::allSlugs());
    }
}
