<?php

namespace App\Models;

use App\Core\Database;

final class CustomerAvatar
{
    public static function tokenForUser(int $userId): ?string
    {
        $query = Database::connection()->prepare('SELECT token FROM customer_avatars WHERE user_id = ?');
        $query->execute([$userId]);

        return $query->fetchColumn() ?: null;
    }

    public static function image(string $token): ?string
    {
        if (!preg_match('/\A[a-f0-9]{32}\z/', $token)) {
            return null;
        }

        $query = Database::connection()->prepare('SELECT image FROM customer_avatars WHERE token = ?');
        $query->execute([$token]);

        return $query->fetchColumn() ?: null;
    }

    public static function saveUpload(int $userId, array $file): bool
    {
        $jpeg = \App\Services\AvatarImage::fromUpload($file);
        if ($jpeg === null) return false;

        $token = bin2hex(random_bytes(16));
        Database::connection()->prepare('INSERT INTO customer_avatars (user_id, token, image) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE token = VALUES(token), image = VALUES(image)')
            ->execute([$userId, $token, $jpeg]);

        return true;
    }

    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $letters = array_map(static fn (string $word): string => mb_substr($word, 0, 1), array_slice($words, 0, 2));

        return mb_strtoupper(implode('', $letters)) ?: '?';
    }
}
