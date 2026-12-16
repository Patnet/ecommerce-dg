<?php

use Dotenv\Dotenv;

if (!function_exists('config')) {
    /**
     * @param mixed $default
     * @return mixed
     */
    function config(string $key, $default = null)
    {
        static $dotenvLoaded = false;

        if (!$dotenvLoaded) {
            $rootDir = __DIR__ . '/..';
            if (file_exists($rootDir . '/.env')) {
                Dotenv::createImmutable($rootDir)->safeLoad();
            }
            $dotenvLoaded = true;
        }

        // Rebuilt on every call (not cached) so that tests which change
        // environment variables mid-process (putenv) see the new value
        // immediately, regardless of call order against other tests.
        $env = static function (string $name, $default = null) {
            $value = getenv($name);
            return $value !== false ? $value : ($_ENV[$name] ?? $default);
        };

        $items = [
                'app' => [
                    'name' => $env('APP_NAME', 'Grace Collections'),
                    'env' => $env('APP_ENV', 'local'),
                    'url' => rtrim((string) $env('APP_URL', 'https://thegracecollectionsbydg.co.uk'), '/'),
                    'public_url' => $env('APP_PUBLIC_URL', 'https://thegracecollectionsbydg.co.uk'),
                    'admin_public_access' => filter_var($env('ADMIN_PUBLIC_ACCESS', 'false'), FILTER_VALIDATE_BOOLEAN),
                ],
                'database' => [
                    'host' => $env('DB_HOST', '127.0.0.1'),
                    'port' => $env('DB_PORT', '3306'),
                    'name' => $env('DB_NAME', 'grace_db'),
                    'user' => $env('DB_USER', 'root'),
                    'pass' => $env('DB_PASS', ''),
                ],
                'ebay' => [
                    'app_id' => $env('EBAY_APP_ID', ''),
                    'dev_id' => $env('EBAY_DEV_ID', ''),
                    'cert_id' => $env('EBAY_CERT_ID', ''),
                    'user_access_token' => $env('EBAY_USER_ACCESS_TOKEN', ''),
                    'seller' => $env('EBAY_SELLER', 'gis3620'),
                    'oauth_setup_key' => $env('EBAY_OAUTH_SETUP_KEY', ''),
                    'ru_name' => $env('EBAY_RU_NAME', ''),
                ],
                'stripe' => [
                    'secret_key' => $env('STRIPE_SECRET_KEY'),
                    'webhook_secret' => $env('STRIPE_WEBHOOK_SECRET'),
                    'paypal' => $env('STRIPE_PAYPAL', '0'),
                ],
                'integration_master_key' => $env('DG_INTEGRATION_MASTER_KEY'),
                'telegram' => ['bot_token' => $env('TELEGRAM_BOT_TOKEN'), 'chat_id' => $env('TELEGRAM_CHAT_ID')],
                'b2' => [
                    'key_id' => $env('B2_KEY_ID'),
                    'app_key' => $env('B2_APP_KEY'),
                    'bucket_id' => $env('B2_BUCKET_ID'),
                ],
                'brevo' => [
                    'api_key' => $env('BREVO_API_KEY'),
                    'from_address' => $env('MAIL_FROM_ADDRESS'),
                    'from_name' => $env('MAIL_FROM_NAME', 'The Grace Collections by D&G'),
                ],
                'translation' => [
                    'api_key' => $env('DEEPL_API_KEY', ''),
                ],
                'backup' => [
                    'mysqldump' => $env('DG_MYSQLDUMP_BIN', '/Applications/MAMP/Library/bin/mysql80/bin/mysqldump'),
                    'mysql' => $env('DG_MYSQL_BIN', '/Applications/MAMP/Library/bin/mysql80/bin/mysql'),
                ],
                'ultramsg' => [
                    'instance_id' => $env('ULTRAMSG_INSTANCE_ID'),
                    'token' => $env('ULTRAMSG_TOKEN'),
                ],
            ];

        [$group, $field] = array_pad(explode('.', $key, 2), 2, null);
        if ($field !== null && isset(\App\Services\IntegrationSettings::GROUPS[$group][2][$field])) {
            $overrides = \App\Services\IntegrationSettings::read($group);
            if (isset($overrides[$field])) {
                return $overrides[$field];
            }
        }

        $value = $items;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('tooltip')) {
    function tooltip(string $label, string $html): string
    {
        return '<span class="tooltip">' . $html . '<span role="tooltip">' . htmlspecialchars($label) . '</span></span>';
    }
}
