<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class PasswordReset
{
    public static function issue(int $userId): ?string
    {
        $db = Database::connection();
        $db->beginTransaction();

        try {
            self::lockUser($db, $userId);
            $lookup = $db->prepare('SELECT user_id FROM password_resets
                WHERE user_id = :id AND created_at > NOW() - INTERVAL 1 MINUTE');
            $lookup->execute(['id' => $userId]);
            if ($lookup->fetchColumn() !== false) {
                $db->commit();
                return null;
            }

            $token = bin2hex(random_bytes(32));
            $stmt = $db->prepare('INSERT INTO password_resets (user_id, token_hash, created_at, expires_at)
                VALUES (:id, :hash, NOW(), NOW() + INTERVAL 30 MINUTE)
                ON DUPLICATE KEY UPDATE token_hash = VALUES(token_hash),
                    created_at = VALUES(created_at), expires_at = VALUES(expires_at)');
            $stmt->execute(['id' => $userId, 'hash' => hash('sha256', $token)]);
            $db->commit();

            return $token;
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }

    private static function lockUser(PDO $db, int $userId): void
    {
        $lock = $db->prepare('SELECT id FROM users WHERE id = :id FOR UPDATE');
        $lock->execute(['id' => $userId]);
        $lock->fetchColumn();
    }

    public static function validUser(string $token): ?int
    {
        if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            return null;
        }

        $stmt = Database::connection()->prepare(
            'SELECT user_id FROM password_resets WHERE token_hash = :hash AND expires_at > NOW()'
        );
        $stmt->execute(['hash' => hash('sha256', $token)]);
        $userId = $stmt->fetchColumn();

        return $userId === false ? null : (int) $userId;
    }

    public static function consume(string $token, string $password): bool
    {
        $userId = self::validUser($token);
        if ($userId === null) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $db = Database::connection();
        $db->beginTransaction();

        try {
            self::lockUser($db, $userId);
            $delete = $db->prepare(
                'DELETE FROM password_resets WHERE user_id = :id AND token_hash = :hash AND expires_at > NOW()'
            );
            $delete->execute(['id' => $userId, 'hash' => hash('sha256', $token)]);
            if ($delete->rowCount() !== 1) {
                $db->rollBack();
                return false;
            }

            $update = $db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $update->execute(['id' => $userId, 'hash' => $hash]);
            $db->commit();

            return true;
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }
}
