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

    public static function authorizeUrl(?string $state = null): string
    {
        return 'https://auth.ebay.com/oauth2/authorize?' . http_build_query([
            'client_id' => config('ebay.app_id'),
            'redirect_uri' => config('ebay.ru_name'),
            'response_type' => 'code',
            'state' => $state,
            'scope' => 'https://api.ebay.com/oauth/api_scope',
        ]);
    }

    public function exchangeCode(string $code): array
    {
        return $this->requestToken([
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => config('ebay.ru_name'),
        ]);
    }

    public function refresh(string $refreshToken): array
    {
        return $this->requestToken(['grant_type' => 'refresh_token', 'refresh_token' => $refreshToken]);
    }

    private function requestToken(array $fields): array
    {
        $response = $this->http->postForm(
            'https://api.ebay.com/identity/v1/oauth2/token',
            $fields,
            ['Authorization: Basic ' . base64_encode(config('ebay.app_id') . ':' . config('ebay.cert_id'))]
        );

        $data = json_decode($response->body(), true);
        $data = is_array($data) ? $data : [];

        if ($response->status() !== 200 || !isset($data['access_token'])) {
            if (($data['error'] ?? '') === 'invalid_grant') {
                throw new EbayTokenRejected('Autorisation refusée. Reconnectez le compte eBay.');
            }
            throw new RuntimeException('Échange OAuth eBay indisponible. Réessayez plus tard.');
        }

        return $data;
    }
}
