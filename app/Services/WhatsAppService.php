<?php

namespace App\Services;

use App\Core\Lang;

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

    public function sendProductShare(string $phone, array $product): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        $response = $this->http->postForm(
            'https://api.ultramsg.com/' . config('ultramsg.instance_id') . '/messages/chat',
            [
                'to' => $phone,
                'token' => config('ultramsg.token'),
                'body' => self::message($product),
            ]
        );

        return $response->status() >= 200 && $response->status() < 300;
    }

    public static function shareLink(array $product): string
    {
        return 'https://wa.me/?text=' . rawurlencode(self::message($product));
    }

    private static function message(array $product): string
    {
        $url = config('app.url') . Lang::url('/produit/' . rawurlencode($product['slug']));

        return $product['name'] . "\n" . $url;
    }
}
