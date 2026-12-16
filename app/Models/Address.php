<?php

namespace App\Models;

use App\Core\Database;

class Address
{
    public const KINDS = ['billing', 'shipping'];
    public const FIELD_LIMITS = [
        'full_name' => 190,
        'line1' => 190,
        'line2' => 190,
        'city' => 120,
        'postcode' => 20,
        'phone' => 30,
    ];
    public const REQUIRED = ['full_name', 'line1', 'city', 'postcode'];

    public static function forUser(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM addresses WHERE user_id = :user_id AND kind IS NOT NULL'
        );
        $stmt->execute(['user_id' => $userId]);

        return array_column($stmt->fetchAll(), null, 'kind');
    }

    public static function saveManyForUser(int $userId, array $addressesByKind): void
    {
        foreach (self::KINDS as $kind) {
            $fields = $addressesByKind[$kind] ?? [];
            if ($fields === [] || array_filter($fields) === []) {
                continue;
            }
            self::saveForUser($userId, $kind, $fields);
        }
    }

    public static function saveForUser(int $userId, string $kind, array $fields): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO addresses (user_id, kind, full_name, line1, line2, city, postcode, phone, country)
             VALUES (:user_id, :kind, :full_name, :line1, :line2, :city, :postcode, :phone, \'GB\')
             ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), line1 = VALUES(line1),
                line2 = VALUES(line2), city = VALUES(city), postcode = VALUES(postcode),
                phone = VALUES(phone), country = VALUES(country)'
        );
        $stmt->execute(['user_id' => $userId, 'kind' => $kind] + $fields);
    }
}
