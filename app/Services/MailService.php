<?php

namespace App\Services;

use App\Models\Order;

class MailService
{
    public function __construct(private HttpClientInterface $http = new CurlHttpClient())
    {
    }

    public function sendOrderConfirmation(int $orderId, string $toEmail): bool
    {
        $order = Order::find($orderId);

        return $this->send(
            $toEmail,
            'Confirmation de votre commande #' . $orderId,
            '<p>Merci pour votre commande #' . $orderId . ', total : ' . number_format(($order['total_cents'] ?? 0) / 100, 2) . ' GBP.</p>'
        );
    }

    public function sendPasswordReset(string $toEmail, string $resetToken): bool
    {
        return $this->send(
            $toEmail,
            'Réinitialisation de votre mot de passe',
            '<p>Utilisez ce code pour réinitialiser votre mot de passe : ' . htmlspecialchars($resetToken) . '</p>'
        );
    }

    protected function send(string $to, string $subject, string $htmlBody): bool
    {
        $response = $this->http->post('https://api.brevo.com/v3/smtp/email', [
            'sender' => ['email' => config('brevo.from_address')],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $htmlBody,
        ], [
            'api-key: ' . config('brevo.api_key'),
        ]);

        return $response->status() >= 200 && $response->status() < 300;
    }
}
