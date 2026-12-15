<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';

use App\Services\CartReminder;

$send = in_array('--send', $argv, true);
if ($send && (config('app.env') !== 'production' || !config('brevo.api_key') || !config('brevo.from_address'))) {
    fwrite(STDERR, "L’envoi réel requiert un environnement de production et Brevo configuré.\n");
    exit(1);
}

$failed = 0;
foreach (CartReminder::candidates() as $reminder) {
    $id = (int) $reminder['id'];
    $result = $send ? CartReminder::send($id) : null;
    $failed += $result === false ? 1 : 0;
    $state = !$send ? 'simulation' : match ($result) {
        true => 'acceptée par Brevo',
        false => 'envoi échoué',
        null => 'ignorée',
    };
    echo "Panier #$id · {$reminder['reminder_language']} · $state\n";
}
exit($failed > 0 ? 1 : 0);
