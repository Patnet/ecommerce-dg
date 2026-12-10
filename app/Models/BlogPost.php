<?php

namespace App\Models;

use App\Core\Database;

class BlogPost
{
    public static function findBySlug(string $slug): ?array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT * FROM blog_posts WHERE slug = :slug AND published_at IS NOT NULL AND published_at <= NOW()'
        );
        $stmt->execute(['slug' => $slug]);
        $post = $stmt->fetch();

        return $post === false ? null : $post;
    }

    public static function paginate(int $page = 1, int $perPage = 6): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT * FROM blog_posts WHERE published_at IS NOT NULL AND published_at <= NOW() ORDER BY published_at DESC LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue('limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue('offset', ($page - 1) * $perPage, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function allPublishedSlugs(): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->query(
            'SELECT slug FROM blog_posts WHERE published_at IS NOT NULL AND published_at <= NOW() ORDER BY id ASC'
        );

        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function countPublished(): int
    {
        $pdo = Database::connection();
        $stmt = $pdo->query('SELECT COUNT(*) FROM blog_posts WHERE published_at IS NOT NULL AND published_at <= NOW()');

        return (int) $stmt->fetchColumn();
    }

    public static function related(int $excludeId, int $limit = 3): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT * FROM blog_posts WHERE id != :exclude_id AND published_at IS NOT NULL AND published_at <= NOW() ORDER BY published_at DESC LIMIT :limit'
        );
        $stmt->bindValue('exclude_id', $excludeId, \PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
