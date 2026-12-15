<?php

namespace App\Services;

use RuntimeException;

class EbayOAuth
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

    public static function authorizeUrl(): string
    {
        return 'https://auth.ebay.com/oauth2/authorize?' . http_build_query([
            'client_id' => config('ebay.app_id'),
            'redirect_uri' => config('ebay.ru_name'),
            'response_type' => 'code',
            'scope' => 'https://api.ebay.com/oauth/api_scope',
        ]);
    }

    public function exchangeCode(string $code): array
    {
        $response = $this->http->postForm(
            'https://api.ebay.com/identity/v1/oauth2/token',
            [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => config('ebay.ru_name'),
            ],
            ['Authorization: Basic ' . base64_encode(config('ebay.app_id') . ':' . config('ebay.cert_id'))]
        );

        $data = json_decode($response->body(), true);
        $data = is_array($data) ? $data : [];

        if ($response->status() !== 200 || !isset($data['access_token'])) {
            throw new RuntimeException($data['error_description'] ?? 'eBay a refusé l’échange du code d’autorisation.');
        }

        return $data;
    }
}
