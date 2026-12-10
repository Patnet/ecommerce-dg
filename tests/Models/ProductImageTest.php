<?php

use App\Core\Database;
use App\Models\ProductImage;
use Tests\TestCase;

class ProductImageTest extends TestCase
{
    public function test_for_product_returns_images_ordered_by_sort_order(): void
    {
        $productId = $this->seedProduct();
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO product_images (product_id, url, sort_order) VALUES (:product_id, :url, :sort_order)')
            ->execute(['product_id' => $productId, 'url' => '/assets/images/products/x/2.jpg', 'sort_order' => 1]);
        $pdo->prepare('INSERT INTO product_images (product_id, url, sort_order) VALUES (:product_id, :url, :sort_order)')
            ->execute(['product_id' => $productId, 'url' => '/assets/images/products/x/1.jpg', 'sort_order' => 0]);

        $images = ProductImage::forProduct($productId);

        $this->assertSame('/assets/images/products/x/1.jpg', $images[0]['url']);
        $this->assertSame('/assets/images/products/x/2.jpg', $images[1]['url']);
    }

    public function test_for_product_returns_empty_array_when_none(): void
    {
        $productId = $this->seedProduct();

        $this->assertSame([], ProductImage::forProduct($productId));
    }
}
