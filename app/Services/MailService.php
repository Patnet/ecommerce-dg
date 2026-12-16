<?php

namespace App\Services;

use App\Core\Lang;
use App\Models\Order;
use App\Models\OrderItem;

class MailService
{
    /** @var (\Closure(): self)|null */
    private static ?\Closure $factory = null;

    public function __construct(private ?HttpClientInterface $http = null)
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

    public function sendCartReminder(string $toEmail): bool
    {
        $publicUrl = rtrim((string) config('app.public_url'), '/');
        $signInUrl = Lang::url('/compte/connexion') . '?return_to=' . rawurlencode(Lang::url('/panier'));
        $subject = Lang::t('cart.reminder_subject');
        return $this->send($toEmail, $subject, $this->layout(
            '<h1 style="font-family:Georgia,serif;">' . htmlspecialchars($subject) . '</h1>'
            . '<p style="margin:0 0 24px;">' . htmlspecialchars(Lang::t('cart.reminder_body')) . '</p>'
            . $this->button(Lang::t('cart.title'), $publicUrl . $signInUrl),
            $publicUrl
        ));
    }

    public function sendWelcomeEmail(string $toEmail, string $firstName): bool
    {
        $publicUrl = rtrim((string) config('app.public_url'), '/');
        $accountUrl = $publicUrl . Lang::url('/compte');
        $shopUrl = $publicUrl . Lang::url('/boutique');

        return $this->send(
            $toEmail,
            Lang::t('email.welcome_subject'),
            $this->layout(
                '<h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:28px;line-height:1.2;color:#2E2A26;">'
                . htmlspecialchars(sprintf(Lang::t('email.welcome_heading'), $firstName)) . '</h1>'
                . '<p style="margin:0 0 24px;line-height:1.6;">' . htmlspecialchars(Lang::t('email.welcome_body')) . '</p>'
                . $this->button(Lang::t('email.welcome_account'), $accountUrl)
                . '<p style="margin:20px 0 0;"><a style="color:#705846;text-decoration:underline;" href="'
                . htmlspecialchars($shopUrl) . '">' . htmlspecialchars(Lang::t('email.welcome_shop')) . '</a></p>',
                $publicUrl
            )
        );
    }

    public function sendOrderConfirmation(int $orderId, string $toEmail): bool
    {
        $order = Order::find($orderId);
        if ($order === null) {
            return false;
        }

        $publicUrl = rtrim((string) config('app.public_url'), '/');
        $rows = '';
        foreach (OrderItem::detailsForOrder($orderId) as $item) {
            $quantity = (int) $item['quantity'];
            $lineTotal = number_format((int) $item['unit_price_cents'] * $quantity / 100, 2);
            $variant = $item['variant_value'] === null ? '' : '<br>' . htmlspecialchars(Lang::t('compare.variant') . ' · ' . $item['variant_value']);
            $rows .= '<tr><td style="padding:12px 8px 12px 0;border-bottom:1px solid #EDE7DD;">'
                . '<strong>' . htmlspecialchars($item['product_name']) . '</strong>' . $variant
                . '<br>' . htmlspecialchars(Lang::t('account.quantity')) . ' ' . $quantity
                . '</td><td style="padding:12px 0;border-bottom:1px solid #EDE7DD;text-align:right;white-space:nowrap;">&pound;'
                . $lineTotal . '</td></tr>';
        }

        $shippingHtml = '';
        $shipping = json_decode($order['shipping_address'] ?? 'null', true);
        if (is_array($shipping)) {
            $locality = implode(', ', array_filter([$shipping['city'] ?? '', $shipping['state'] ?? '', $shipping['postcode'] ?? '']));
            $country = ($shipping['country'] ?? '') === 'GB'
                ? Lang::t('account.address_country')
                : ($shipping['country'] ?? '');
            $lines = array_filter([$shipping['name'] ?? '', $shipping['line1'] ?? '', $shipping['line2'] ?? '', $locality, $country]);
            $shippingHtml = '<h2 style="margin:0 0 6px;font-size:16px;">' . htmlspecialchars(Lang::t('account.shipping_address')) . '</h2>'
                . '<p style="margin:0 0 24px;line-height:1.55;">'
                . implode('<br>', array_map('htmlspecialchars', $lines)) . '</p>';
        }

        $subject = sprintf(Lang::t('email.order_subject'), $orderId);

        return $this->send(
            $toEmail,
            $subject,
            $this->layout(
                '<h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:28px;line-height:1.2;color:#2E2A26;">'
                . htmlspecialchars($subject) . '</h1>'
                . '<p style="margin:0 0 16px;line-height:1.6;">' . htmlspecialchars(Lang::t('email.order_thanks')) . '</p>'
                . '<table role="presentation" width="100%" style="border-collapse:collapse;">' . $rows . '</table>'
                . (empty($order['shipping_method']) ? '' : '<p style="margin:16px 0 0;text-align:right;">'
                    . htmlspecialchars(Lang::t('checkout.shipping_method')) . ' &middot; '
                    . htmlspecialchars(Lang::t('checkout.shipping_' . $order['shipping_method'])) . '</p>')
                . '<p style="margin:4px 0 24px;font-weight:bold;text-align:right;">'
                . htmlspecialchars(Lang::t('account.total')) . ' &pound;' . number_format($order['total_cents'] / 100, 2) . '</p>'
                . $shippingHtml
                . $this->button(Lang::t('account.orders_title'), $publicUrl . Lang::url('/compte/commandes')),
                $publicUrl
            )
        );
    }

    public function sendPasswordReset(string $toEmail, string $resetToken): bool
    {
        $url = rtrim((string) config('app.url'), '/') . Lang::url('/compte/reinitialiser')
            . '?token=' . rawurlencode($resetToken);
        $title = Lang::t('auth.reset_title');

        return $this->send(
            $toEmail,
            $title . ' · The Grace Collections by D&G',
            $this->layout(
                '<h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:28px;line-height:1.2;color:#2E2A26;">'
                . htmlspecialchars($title) . '</h1>'
                . '<p style="margin:0 0 24px;line-height:1.6;">' . htmlspecialchars(Lang::t('auth.reset_email_body')) . '</p>'
                . $this->button($title, $url)
                . '<p style="margin:20px 0 0;line-height:1.6;">' . htmlspecialchars(Lang::t('auth.reset_email_note')) . '</p>',
                (string) config('app.public_url')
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
    private function layout(string $bodyHtml, ?string $publicUrl = null): string
    {
        $logoUrl = rtrim($publicUrl ?? config('app.url'), '/') . '/assets/images/logo-dg.png';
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
        $apiKey = config('brevo.api_key');
        $fromAddress = config('brevo.from_address');
        if ($this->http === null && (!$apiKey || !$fromAddress)) {
            return false;
        }

        $body = [
            'sender' => ['name' => config('brevo.from_name'), 'email' => $fromAddress],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $htmlBody,
        ];

        if ($replyTo !== null) {
            $body['replyTo'] = ['email' => $replyTo];
        }

        $response = ($this->http ?? new CurlHttpClient())->post('https://api.brevo.com/v3/smtp/email', $body, [
            'api-key: ' . $apiKey,
        ]);

        return $response->status() >= 200 && $response->status() < 300;
    }
}
