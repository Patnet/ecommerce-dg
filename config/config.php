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
                ],
                'database' => [
                    'host' => $env('DB_HOST', '127.0.0.1'),
                    'port' => $env('DB_PORT', '3306'),
                    'name' => $env('DB_NAME', 'grace_db'),
                    'user' => $env('DB_USER', 'root'),
                    'pass' => $env('DB_PASS', ''),
                ],
                'stripe' => [
                    'secret_key' => $env('STRIPE_SECRET_KEY'),
                    'webhook_secret' => $env('STRIPE_WEBHOOK_SECRET'),
                ],
                'brevo' => [
                    'api_key' => $env('BREVO_API_KEY'),
                    'from_address' => $env('MAIL_FROM_ADDRESS'),
                ],
                'ultramsg' => [
                    'instance_id' => $env('ULTRAMSG_INSTANCE_ID'),
                    'token' => $env('ULTRAMSG_TOKEN'),
                ],
            ];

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
