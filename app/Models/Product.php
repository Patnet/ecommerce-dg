<?php

namespace App\Models;

use App\Core\Database;

class Product
{
    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $product = $stmt->fetch();

        return $product === false ? null : $product;
    }

    public static function allSlugs(): array
    {
        $pdo = Database::connection();

        return $pdo->query('SELECT slug FROM products ORDER BY id ASC')->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product === false ? null : $product;
    }

    /**
     * @param array{category_id?:int} $filters
     */
    public static function paginate(array $filters = [], string $sort = 'default', int $page = 1, int $perPage = 12): array
    {
        $pdo = Database::connection();
        $where = [];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[] = 'category_id = :category_id';
            $params['category_id'] = $filters['category_id'];
        }

        $orderBy = match ($sort) {
            'price_asc' => 'price_cents ASC, id ASC',
            'price_desc' => 'price_cents DESC, id ASC',
            default => 'created_at DESC, id DESC',
        };

        $sql = 'SELECT * FROM products';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= " ORDER BY {$orderBy} LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue('limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue('offset', ($page - 1) * $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param array{category_id?:int} $filters
     */
    public static function count(array $filters = []): int
    {
        $pdo = Database::connection();
        $where = [];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[] = 'category_id = :category_id';
            $params['category_id'] = $filters['category_id'];
        }

        $sql = 'SELECT COUNT(*) FROM products';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public static function approvedReviews(int $productId): array
    {
        return Review::approvedForProduct($productId);
    }

    public static function related(?int $categoryId, int $excludeId, int $limit = 4): array
    {
        $pdo = Database::connection();

        if ($categoryId === null) {
            return [];
        }

        $stmt = $pdo->prepare(
            'SELECT * FROM products WHERE category_id = :category_id AND id != :exclude_id ORDER BY created_at DESC LIMIT :limit'
        );
        $stmt->bindValue('category_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue('exclude_id', $excludeId, \PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
