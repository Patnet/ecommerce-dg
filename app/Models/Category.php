<?php

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();

        return $category === false ? null : $category;
    }

    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $category = $stmt->fetch();

        return $category === false ? null : $category;
    }

    public static function withProducts(): array
    {
        return Database::connection()->query(
            'SELECT c.*, totals.product_count
             FROM categories c
             INNER JOIN (
                 SELECT category_id, COUNT(*) AS product_count
                 FROM products
                 WHERE category_id IS NOT NULL
                 GROUP BY category_id
             ) totals ON totals.category_id = c.id
             ORDER BY c.parent_id IS NULL DESC, c.name ASC'
        )->fetchAll();
    }

    public static function tree(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM categories ORDER BY parent_id IS NULL DESC, name ASC')->fetchAll();
    }
}
