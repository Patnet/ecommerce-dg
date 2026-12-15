<?php

namespace App\Core;

final class PublicFormLimit
{
    public static function allow(string $scope, string $identity, int $limit, int $seconds): bool
    {
        $now = time();
        $expires = (intdiv($now, $seconds) + 1) * $seconds;
        $bucket = hash('sha256', $scope . ':' . $expires . ':' . $identity);
        $db = Database::connection();
        $query = $db->prepare(
            'INSERT INTO public_form_limits (bucket, hits, expires_at) VALUES (?, LAST_INSERT_ID(1), ?)
             ON DUPLICATE KEY UPDATE hits = LAST_INSERT_ID(LEAST(hits + 1, ?))'
        );
        $query->execute([$bucket, $expires, $limit + 1]);
        $allowed = (int) $db->lastInsertId() <= $limit;
        if (random_int(1, 100) === 1) {
            $db->prepare('DELETE FROM public_form_limits WHERE expires_at <= ? LIMIT 1000')->execute([$now]);
        }

        return $allowed;
    }
}
