<?php

namespace App\Services;

use RuntimeException;

final class EbayTokens
{
    private static function directory(): string
    {
        $base = dirname(__DIR__, 2) . '/storage/ebay-oauth/';
        $dir = $base . hash('sha256', config('ebay.app_id') . ':' . config('ebay.seller') . ':' . config('database.name'));
        if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
            throw new RuntimeException('Stockage eBay inaccessible.');
        }
        return $dir;
    }

    private static function locked(callable $operation): mixed
    {
        $dir = self::directory();
        $lock = fopen($dir . '/lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException('Stockage eBay indisponible.');
        try {
            return $operation($dir);
        } finally {
            fclose($lock);
        }
    }

    private static function write(string $path, array $data): void
    {
        $json = json_encode($data, JSON_THROW_ON_ERROR);
        $temp = tempnam(dirname($path), 'oauth');
        if (!$temp || file_put_contents($temp, $json) !== strlen($json) || !rename($temp, $path)) {
            if ($temp) @unlink($temp);
            throw new RuntimeException('Impossible de sauvegarder les identifiants eBay.');
        }
    }

    private static function read(string $path): array
    {
        if (!is_file($path)) return [];
        $data = json_decode((string) file_get_contents($path), true);
        if (!is_array($data)) throw new RuntimeException('Stockage eBay illisible.');
        return $data;
    }

    public static function begin(): string
    {
        $state = bin2hex(random_bytes(32));
        self::locked(fn ($dir) => self::write($dir . '/pending', [
            'hash' => hash('sha256', $state), 'until' => time() + 900,
        ]));
        return EbayOAuth::authorizeUrl($state);
    }

    public static function consumeState(string $state): bool
    {
        return self::locked(static function ($dir) use ($state) {
            $pending = self::read($dir . '/pending');
            if (($pending['until'] ?? 0) <= time() || !hash_equals($pending['hash'], hash('sha256', $state))) return false;
            return unlink($dir . '/pending');
        });
    }

    private static function save(string $dir, array $response, array $old = []): string
    {
        $access = $response['access_token'] ?? '';
        $refresh = $response['refresh_token'] ?? $old['refresh'] ?? '';
        if (!$access || !$refresh || strpbrk($access, "\r\n") !== false || ($response['expires_in'] ?? 0) <= 0) {
            throw new RuntimeException('Réponse eBay incomplète. Reconnectez le compte vendeur.');
        }
        self::write($dir . '/tokens', [
            'access' => $access, 'refresh' => $refresh, 'expires' => time() + (int) $response['expires_in'],
            'refresh_until' => isset($response['refresh_token_expires_in'])
                ? time() + (int) $response['refresh_token_expires_in'] : ($old['refresh_until'] ?? null),
        ]);
        return $access;
    }

    public static function connect(array $response): void
    {
        self::locked(fn ($dir) => self::save($dir, $response));
    }

    public static function renewable(): bool
    {
        $data = self::read(self::directory() . '/tokens');
        return !empty($data['refresh']) && ($data['refresh_until'] ?? PHP_INT_MAX) > time();
    }

    public static function access(?string $rejected = null): string
    {
        return self::locked(static function ($dir) use ($rejected) {
            $data = self::read($dir . '/tokens');
            if (!$data) {
                $legacy = trim((string) config('ebay.user_access_token'));
                if ($legacy && $rejected === null && !strpbrk($legacy, "\r\n")) return $legacy;
                throw new RuntimeException('Reconnectez le compte vendeur dans la rubrique eBay.');
            }
            if ($data['expires'] > time() + 300 && $data['access'] !== $rejected) return $data['access'];
            if (($data['refresh_until'] ?? PHP_INT_MAX) <= time()) {
                throw new RuntimeException('Autorisation expirée. Reconnectez le compte eBay.');
            }
            try {
                $response = EbayOAuth::make()->refresh($data['refresh']);
            } catch (EbayTokenRejected $error) {
                self::write($dir . '/tokens', ['refresh_until' => 0, 'expires' => 0]);
                throw $error;
            }
            return self::save($dir, $response, $data);
        });
    }
}
