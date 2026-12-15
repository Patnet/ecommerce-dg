<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$expected = $argv[1] ?? '';
if (!in_array($expected, ['staging', 'production'], true)) {
    fwrite(STDERR, "Usage: php scripts/check-deployment.php staging|production\n");
    exit(2);
}

$url = parse_url((string) config('app.url'));
$checks = [
    'APP_ENV matches the target' => config('app.env') === $expected,
    'APP_URL is an HTTPS origin' => is_array($url) && ($url['scheme'] ?? null) === 'https'
        && !empty($url['host'])
        && !isset($url['user']) && !isset($url['pass']) && !isset($url['query']) && !isset($url['fragment'])
        && ($url['path'] ?? '') === '',
    'Stripe key matches the target mode' => str_starts_with(
        (string) config('stripe.secret_key'),
        $expected === 'staging' ? 'sk_test_' : 'sk_live_'
    ),
    'Stripe webhook secret is configured' => str_starts_with((string) config('stripe.webhook_secret'), 'whsec_'),
    'Brevo sender and API key are configured' => filter_var(config('brevo.from_address'), FILTER_VALIDATE_EMAIL) !== false
        && (string) config('brevo.api_key') !== '',
    'Application runtime extensions are enabled' => extension_loaded('pdo_mysql')
        && extension_loaded('curl') && extension_loaded('mbstring'),
];

foreach ($checks as $label => $pass) {
    echo ($pass ? '[OK] ' : '[FAIL] '), $label, PHP_EOL;
}
exit(in_array(false, $checks, true) ? 1 : 0);
