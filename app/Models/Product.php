<?php

namespace App\Models;

use App\Core\Database;

class Product
{
    public static function storefrontText(array $product): array
    {
        if (\App\Core\Lang::current() === 'fr') {
            $product['name'] = ($product['name_fr'] ?? '') !== '' ? $product['name_fr'] : $product['name'];
            if (($product['description_fr'] ?? '') !== '') {
                $product['description'] = $product['description_fr'];
            }
        }
        return $product;
    }

    public static function reference(int $id): string
    {
        return sprintf('DG-P%06d', $id);
    }

    public static function recordView(int $id): void
    {
        Database::connection()->prepare('UPDATE products SET view_count = view_count + 1 WHERE id = ?')->execute([$id]);
    }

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

    public static function comparisonChoices(int $excludedId, ?int $secondExcludedId = null): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.name, p.name_fr, p.slug, p.price_cents, p.sale_price_cents,
                    (SELECT i.url FROM product_images i WHERE i.product_id = p.id
                     ORDER BY i.sort_order, i.id LIMIT 1) AS image
             FROM products p
             WHERE p.id NOT IN (:first_id, :second_id)
             ORDER BY p.name, p.id'
        );
        $stmt->execute(['first_id' => $excludedId, 'second_id' => $secondExcludedId ?? $excludedId]);

        return $stmt->fetchAll();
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
     * @param array{category_id?:int, search?:string} $filters
     */
    public static function paginate(array $filters = [], string $sort = 'default', int $page = 1, int $perPage = 12, int $pageCount = 1): array
    {
        $pdo = Database::connection();
        $where = [];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[] = 'category_id = :category_id';
            $params['category_id'] = $filters['category_id'];
        }
        if (($filters['search'] ?? '') !== '') {
            $where[] = '(LOCATE(:search, name) > 0 OR LOCATE(:search_fr, name_fr) > 0)';
            $params['search'] = $params['search_fr'] = $filters['search'];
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
        $stmt->bindValue('limit', $perPage * $pageCount, \PDO::PARAM_INT);
        $stmt->bindValue('offset', ($page - 1) * $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param array{category_id?:int, search?:string} $filters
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
        if (($filters['search'] ?? '') !== '') {
            $where[] = '(LOCATE(:search, name) > 0 OR LOCATE(:search_fr, name_fr) > 0)';
            $params['search'] = $params['search_fr'] = $filters['search'];
        }

        $sql = 'SELECT COUNT(*) FROM products';
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public static function discounted(int $limit = 6): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM products
             WHERE sale_price_cents IS NOT NULL AND sale_price_cents < price_cents
             ORDER BY created_at DESC, id DESC LIMIT :limit'
        );
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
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
