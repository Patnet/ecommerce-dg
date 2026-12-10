<?php

namespace Tests;

use App\Core\Database;
use PDO;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->truncateAllTables();
        $_SESSION = [];
    }

    private function truncateAllTables(): void
    {
        $pdo = Database::connection();
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $pdo->exec("TRUNCATE TABLE `{$table}`");
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    protected function seedCategory(string $name = 'Kitchen', ?string $slug = null): int
    {
        $slug ??= 'kitchen-' . uniqid();
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)')
            ->execute(['name' => $name, 'slug' => $slug]);
        return (int) $pdo->lastInsertId();
    }

    protected function seedProduct(?int $categoryId = null, string $slug = 'traditional-tray', int $priceCents = 860): int
    {
        $categoryId ??= $this->seedCategory();
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO products (category_id, slug, name, description, price_cents) VALUES (:category_id, :slug, :name, :description, :price_cents)')
            ->execute([
                'category_id' => $categoryId,
                'slug' => $slug,
                'name' => 'Traditional Handmade Trays',
                'description' => 'A handmade tray.',
                'price_cents' => $priceCents,
            ]);
        return (int) $pdo->lastInsertId();
    }

    protected function seedBlogPost(string $slug = 'test-post', ?string $publishedAt = '2026-01-01 09:00:00'): int
    {
        $pdo = Database::connection();
        $pdo->prepare(
            'INSERT INTO blog_posts (slug, title, excerpt, body, featured_image, tags, published_at) VALUES (:slug, :title, :excerpt, :body, :featured_image, :tags, :published_at)'
        )->execute([
            'slug' => $slug,
            'title' => 'Test Post Title',
            'excerpt' => 'Test post excerpt.',
            'body' => '<p>Test post body.</p>',
            'featured_image' => '/assets/images/post-1.jpg',
            'tags' => 'Test,Post',
            'published_at' => $publishedAt,
        ]);
        return (int) $pdo->lastInsertId();
    }

    protected function seedVariant(?int $productId = null, int $stockQty = 5): int
    {
        $productId ??= $this->seedProduct();
        $pdo = Database::connection();
        $pdo->prepare('INSERT INTO product_variants (product_id, name, value, stock_qty) VALUES (:product_id, :name, :value, :stock_qty)')
            ->execute([
                'product_id' => $productId,
                'name' => 'Finish',
                'value' => 'Walnut',
                'stock_qty' => $stockQty,
            ]);
        return (int) $pdo->lastInsertId();
    }
}
