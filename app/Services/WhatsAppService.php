<?php

namespace App\Services;

class WhatsAppService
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

    public function isConfigured(): bool
    {
        return config('ultramsg.instance_id') !== null && config('ultramsg.instance_id') !== ''
            && config('ultramsg.token') !== null && config('ultramsg.token') !== '';
    }

    public function sendProductInquiry(string $customerName, string $customerPhone, string $productName): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $digits = preg_replace('/\D+/', '', $customerPhone);
        if ($digits === '' || $digits === null) {
            return false;
        }

        $response = $this->http->postForm(
            'https://api.ultramsg.com/' . config('ultramsg.instance_id') . '/messages/chat',
            [
                'to' => $digits,
                'token' => config('ultramsg.token'),
                'body' => $this->message($customerName, $productName),
            ]
        );

        return $response->status() >= 200 && $response->status() < 300;
    }

    public function fallbackLink(string $shopPhone, string $customerName, string $productName): string
    {
        $digits = preg_replace('/\D+/', '', $shopPhone);

        return 'https://wa.me/' . $digits . '?text=' . rawurlencode($this->message($customerName, $productName));
    }

    private function message(string $customerName, string $productName): string
    {
        return 'Hello ' . $customerName . ', thanks for your interest in "' . $productName . '" at The Grace Collections by D&G. Feel free to reply here with any questions!';
    }
}
