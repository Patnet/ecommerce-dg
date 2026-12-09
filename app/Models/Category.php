<?php

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $category = $stmt->fetch();

        return $category === false ? null : $category;
    }

    public static function tree(): array
    {
        $pdo = Database::connection();
        return $pdo->query('SELECT * FROM categories ORDER BY parent_id IS NULL DESC, name ASC')->fetchAll();
    }
}
