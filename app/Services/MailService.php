<?php

namespace App\Services;

use App\Models\Order;

class MailService
{
    /** @var (\Closure(): self)|null */
    private static ?\Closure $factory = null;

    public function __construct(private HttpClientInterface $http = new CurlHttpClient())
    {
    }

    public static function make(): self
    {
        return self::$factory !== null ? (self::$factory)() : new self();
    }

    /**
     * @param (\Closure(): self)|null $factory
     */
    public static function setFactoryForTests(?\Closure $factory): void
    {
        self::$factory = $factory;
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

    public function sendContactMessage(string $name, string $senderEmail, string $phone, string $message, string $toEmail): bool
    {
        return $this->send(
            $toEmail,
            'New message from ' . $name . ' via the contact form',
            '<p><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>'
            . '<p><strong>Email:</strong> ' . htmlspecialchars($senderEmail) . '</p>'
            . '<p><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>'
            . '<p>' . nl2br(htmlspecialchars($message)) . '</p>',
            $senderEmail
        );
    }

    protected function send(string $to, string $subject, string $htmlBody, ?string $replyTo = null): bool
    {
        $body = [
            'sender' => ['email' => config('brevo.from_address')],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $htmlBody,
        ];

        if ($replyTo !== null) {
            $body['replyTo'] = ['email' => $replyTo];
        }

        $response = $this->http->post('https://api.brevo.com/v3/smtp/email', $body, [
            'api-key: ' . config('brevo.api_key'),
        ]);

        return $response->status() >= 200 && $response->status() < 300;
    }
}
