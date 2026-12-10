<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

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

    public function sendWelcomeEmail(string $toEmail, string $firstName): bool
    {
        $shopUrl = rtrim(config('app.url'), '/') . '/boutique';

        return $this->send(
            $toEmail,
            'Welcome to The Grace Collections by D&G',
            $this->layout(
                '<h1 style="margin:0 0 16px;font-size:22px;color:#1C1C1C;">Welcome, ' . htmlspecialchars($firstName) . '!</h1>'
                . '<p style="margin:0 0 24px;line-height:1.6;">Thanks for creating an account with us. Essentials for every graceful life are just a click away.</p>'
                . $this->button('Start Shopping', $shopUrl)
            )
        );
    }

    public function sendOrderConfirmation(int $orderId, string $toEmail): bool
    {
        $order = Order::find($orderId);
        $items = OrderItem::forOrder($orderId);

        $rows = '';
        foreach ($items as $item) {
            $product = Product::find((int) $item['product_id']);
            $lineTotal = number_format(((int) $item['unit_price_cents'] * (int) $item['quantity']) / 100, 2);
            $rows .= '<tr>'
                . '<td style="padding:8px 0;border-bottom:1px solid #EDE7DD;">' . htmlspecialchars((string) ($product['name'] ?? 'Product')) . ' &times; ' . (int) $item['quantity'] . '</td>'
                . '<td style="padding:8px 0;border-bottom:1px solid #EDE7DD;text-align:right;">&pound;' . $lineTotal . '</td>'
                . '</tr>';
        }

        $total = number_format(($order['total_cents'] ?? 0) / 100, 2);

        return $this->send(
            $toEmail,
            'Confirmation de votre commande #' . $orderId,
            $this->layout(
                '<h1 style="margin:0 0 16px;font-size:22px;color:#1C1C1C;">Thank you for your order!</h1>'
                . '<p style="margin:0 0 24px;line-height:1.6;">Order #' . $orderId . ' is confirmed. Here is a summary:</p>'
                . '<table role="presentation" width="100%" style="border-collapse:collapse;margin-bottom:16px;">' . $rows . '</table>'
                . '<p style="margin:0;font-weight:bold;text-align:right;">Total: &pound;' . $total . '</p>'
            )
        );
    }

    public function sendPasswordReset(string $toEmail, string $resetToken): bool
    {
        return $this->send(
            $toEmail,
            'Réinitialisation de votre mot de passe',
            $this->layout(
                '<h1 style="margin:0 0 16px;font-size:22px;color:#1C1C1C;">Password reset</h1>'
                . '<p style="margin:0 0 24px;line-height:1.6;">Use this code to reset your password:</p>'
                . '<p style="margin:0;font-size:20px;font-weight:bold;letter-spacing:2px;">' . htmlspecialchars($resetToken) . '</p>'
            )
        );
    }

    public function sendContactMessage(string $name, string $senderEmail, string $phone, string $message, string $toEmail): bool
    {
        return $this->send(
            $toEmail,
            'New message from ' . $name . ' via the contact form',
            $this->layout(
                '<h1 style="margin:0 0 16px;font-size:22px;color:#1C1C1C;">New contact form message</h1>'
                . '<p style="margin:0 0 8px;"><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>'
                . '<p style="margin:0 0 8px;"><strong>Email:</strong> ' . htmlspecialchars($senderEmail) . '</p>'
                . '<p style="margin:0 0 16px;"><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>'
                . '<p style="margin:0;line-height:1.6;">' . nl2br(htmlspecialchars($message)) . '</p>'
            ),
            $senderEmail
        );
    }

    /**
     * Wraps transactional email content in the site's branded shell
     * (logo, brand colours, footer) so every email looks consistent
     * with the storefront.
     */
    private function layout(string $bodyHtml): string
    {
        $logoUrl = rtrim(config('app.url'), '/') . '/assets/images/logo-dg.png';
        $year = date('Y');

        return '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F4F1EC;padding:40px 0;font-family:Arial,Helvetica,sans-serif;">'
            . '<tr><td align="center">'
            . '<table role="presentation" width="100%" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;">'
            . '<tr><td style="background:#7A6350;padding:24px;text-align:center;">'
            . '<img src="' . $logoUrl . '" alt="The Grace Collections by D&amp;G" style="height:48px;">'
            . '</td></tr>'
            . '<tr><td style="padding:32px;color:#1C1C1C;font-size:15px;">' . $bodyHtml . '</td></tr>'
            . '<tr><td style="background:#F4F1EC;padding:20px;text-align:center;font-size:12px;color:#7A6350;">'
            . '&copy; ' . $year . ' The Grace Collections by D&amp;G'
            . '</td></tr>'
            . '</table>'
            . '</td></tr>'
            . '</table>';
    }

    private function button(string $label, string $url): string
    {
        return '<a href="' . htmlspecialchars($url) . '" style="display:inline-block;background:#C8A463;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:bold;">'
            . htmlspecialchars($label) . '</a>';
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
