<?php

namespace App\Services;

use App\Core\Database;
use App\Core\Request;
use PDO;

final class IntegrationSettings
{
    public const GROUPS = [
        'stripe' => ['Stripe et PayPal', 'fa-credit-card', [
            'secret_key' => ['Clé secrète Stripe', 'sk_test_… ou sk_live_…', '/\Ask_(?:test|live)_[A-Za-z0-9]+\z/'],
            'webhook_secret' => ['Secret de signature du webhook', 'whsec_…', '/\Awhsec_[A-Za-z0-9]+\z/'],
            'paypal' => ['PayPal via Stripe', '0 = désactivé · 1 = activé', '/\A[01]\z/'],
        ]],
        'ultramsg' => ['WhatsApp · UltraMsg', 'fa-comment', [
            'instance_id' => ['Identifiant de l’instance', 'instance12345', '/\Ainstance[0-9]+\z/'],
            'token' => ['Jeton UltraMsg', 'Jeton de l’instance', '/\A[A-Za-z0-9_-]+\z/'],
        ]],
        'telegram' => ['Telegram', 'fa-paper-plane', [
            'bot_token' => ['Jeton du bot', '123456789:…', '/\A[0-9]+:[A-Za-z0-9_-]+\z/'],
            'chat_id' => ['Identifiant de la conversation', '123456789 ou -100…', '/\A-?[1-9][0-9]{0,18}\z/'],
        ]],
        'b2' => ['Sauvegardes · Backblaze B2', 'fa-cloud-arrow-up', [
            'key_id' => ['Identifiant de clé', 'Application Key ID', '/\A[A-Za-z0-9]+\z/'],
            'app_key' => ['Clé applicative', 'Application Key', '/\A[A-Za-z0-9_+\/=.-]+\z/'],
            'bucket_id' => ['Identifiant du bucket privé', 'Bucket ID', '/\A[A-Za-z0-9]+\z/'],
        ]],
    ];

    private static array $cache = [];

    public static function available(): bool
    {
        return function_exists('sodium_crypto_secretbox') && self::key() !== null;
    }

    private static function key(): ?string
    {
        $raw = base64_decode((string) config('integration_master_key'), true);
        return is_string($raw) && strlen($raw) === 32 ? $raw : null;
    }

    public static function read(string $group): array
    {
        if (!isset(self::GROUPS[$group]) || !self::available()) {
            return [];
        }
        return self::$cache[$group] ??= self::load(Database::connection(), $group);
    }

    private static function load(PDO $db, string $group, bool $lock = false): array
    {
        $query = $db->prepare('SELECT setting_value FROM settings WHERE setting_key = ?' . ($lock ? ' FOR UPDATE' : ''));
        $query->execute(['integration_' . $group]);
        $stored = $query->fetchColumn();
        if ($stored === false) {
            return [];
        }

        $bytes = base64_decode($stored, true);
        $nonceSize = SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;
        $plain = is_string($bytes) && strlen($bytes) >= $nonceSize + SODIUM_CRYPTO_SECRETBOX_MACBYTES
            ? sodium_crypto_secretbox_open(substr($bytes, $nonceSize), substr($bytes, 0, $nonceSize), self::key())
            : false;
        if ($plain === false) {
            throw new \RuntimeException('Impossible de lire la configuration chiffrée.');
        }
        $data = json_decode($plain, true, flags: JSON_THROW_ON_ERROR);
        if (($data['group'] ?? null) !== $group) {
            throw new \RuntimeException('Configuration chiffrée invalide.');
        }
        return $data['fields'];
    }

    public static function save(PDO $db, Request $request, string $group): void
    {
        if (!self::available() || !isset(self::GROUPS[$group])) {
            throw new \InvalidArgumentException('Le chiffrement des intégrations est indisponible.');
        }

        $changes = [];
        foreach (self::GROUPS[$group][2] as $field => [$label, , $pattern]) {
            $value = $request->input($field, '');
            if (!is_string($value) || strlen($value) > 250 || (trim($value) !== '' && !preg_match($pattern, trim($value)))) {
                throw new \InvalidArgumentException('Valeur invalide pour « ' . $label . ' ».');
            }
            if (trim($value) !== '') {
                $changes[$field] = trim($value);
            }
        }

        if ($group === 'stripe' && (isset($changes['secret_key']) !== isset($changes['webhook_secret']))) {
            throw new \InvalidArgumentException('Renseignez ensemble la nouvelle clé Stripe et le secret du webhook du même compte.');
        }
        if ($group === 'stripe' && isset($changes['secret_key'])
            && str_starts_with($changes['secret_key'], 'sk_live_') !== (config('app.env') === 'production')) {
            throw new \InvalidArgumentException('Utilisez des clés Stripe correspondant au mode de cet environnement.');
        }

        $db->beginTransaction();
        try {
            $fields = $changes + self::load($db, $group, true);
            $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
            $cipher = sodium_crypto_secretbox(json_encode(['group' => $group, 'fields' => $fields], JSON_THROW_ON_ERROR), $nonce, self::key());
            $db->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)')
                ->execute(['integration_' . $group, base64_encode($nonce . $cipher)]);
            $db->commit();
            unset(self::$cache[$group]);
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }
}
