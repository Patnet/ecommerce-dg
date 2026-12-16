<?php

use App\Services\EbayOAuth;
use App\Services\HttpClientInterface;
use App\Services\HttpResponse;
use Tests\TestCase;

class EbayOAuthTest extends TestCase
{
    protected function tearDown(): void
    {
        putenv('EBAY_APP_ID');
        putenv('EBAY_CERT_ID');
        parent::tearDown();
    }

    protected function tearDownEbayRuName(): void
    {
        putenv('EBAY_RU_NAME');
    }

    public function test_authorize_url_includes_client_id_redirect_and_scope(): void
    {
        putenv('EBAY_APP_ID=Patrickw-GraceCol-PRD-abc123');
        putenv('EBAY_RU_NAME=Patrickw-GraceCol-PRD-ru-abc123');

        $url = EbayOAuth::authorizeUrl();

        $this->assertStringStartsWith('https://auth.ebay.com/oauth2/authorize?', $url);
        $this->assertStringContainsString('client_id=Patrickw-GraceCol-PRD-abc123', $url);
        $this->assertStringContainsString('redirect_uri=' . rawurlencode('Patrickw-GraceCol-PRD-ru-abc123'), $url);
        $this->assertStringContainsString('response_type=code', $url);
        $this->assertStringContainsString('scope=', $url);

        $this->tearDownEbayRuName();
    }

    public function test_exchange_code_sends_basic_auth_and_returns_access_token_on_success(): void
    {
        putenv('EBAY_APP_ID=my-app-id');
        putenv('EBAY_CERT_ID=my-cert-id');
        putenv('EBAY_RU_NAME=my-ru-name');

        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('postForm')
            ->with(
                'https://api.ebay.com/identity/v1/oauth2/token',
                [
                    'grant_type' => 'authorization_code',
                    'code' => 'the-auth-code',
                    'redirect_uri' => 'my-ru-name',
                ],
                ['Authorization: Basic ' . base64_encode('my-app-id:my-cert-id')]
            )
            ->willReturn(new HttpResponse(200, json_encode([
                'access_token' => 'v^1.1#abc',
                'expires_in' => 7200,
                'refresh_token' => 'v^1.1#refresh',
            ])));

        $result = (new EbayOAuth($http))->exchangeCode('the-auth-code');

        $this->assertSame('v^1.1#abc', $result['access_token']);
        $this->assertSame(7200, $result['expires_in']);

        $this->tearDownEbayRuName();
    }

    public function test_exchange_code_throws_when_ebay_rejects_the_code(): void
    {
        putenv('EBAY_APP_ID=my-app-id');
        putenv('EBAY_CERT_ID=my-cert-id');
        putenv('EBAY_RU_NAME=my-ru-name');

        $http = $this->createMock(HttpClientInterface::class);
        $http->method('postForm')->willReturn(new HttpResponse(400, json_encode([
            'error' => 'invalid_grant',
            'error_description' => 'code is expired',
        ])));

        $this->expectException(\RuntimeException::class);

        try {
            (new EbayOAuth($http))->exchangeCode('bad-code');
        } finally {
            $this->tearDownEbayRuName();
        }
    }

    public function test_automatic_refresh_reuses_refresh_token_and_skips_duplicate_requests(): void
    {
        putenv('EBAY_APP_ID=demo-'.bin2hex(random_bytes(12)));
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->exactly(2))->method('postForm')
            ->with('https://api.ebay.com/identity/v1/oauth2/token', ['grant_type'=>'refresh_token','refresh_token'=>'mock-refresh'], $this->anything())
            ->willReturn(new HttpResponse(200, '{"access_token":"fresh","expires_in":7200}'),
                new HttpResponse(200, '{"access_token":"second","expires_in":7200}'));
        EbayOAuth::setFactoryForTests(fn () => new EbayOAuth($http));
        try {
            \App\Services\EbayTokens::connect(['access_token'=>'old', 'refresh_token'=>'mock-refresh', 'expires_in'=>60]);
            self::assertSame('fresh', \App\Services\EbayTokens::access());
            self::assertSame('fresh', \App\Services\EbayTokens::access());
            self::assertSame('second', \App\Services\EbayTokens::access('fresh'));
            self::assertSame('second', \App\Services\EbayTokens::access('fresh'));
        } finally {
            EbayOAuth::setFactoryForTests(null);
        }
    }

    public function test_revoked_authorization_requires_reconnection(): void
    {
        putenv('EBAY_APP_ID=demo-'.bin2hex(random_bytes(12)));
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())->method('postForm')->willReturn(new HttpResponse(400, '{"error":"invalid_grant"}'));
        EbayOAuth::setFactoryForTests(fn () => new EbayOAuth($http));
        try {
            \App\Services\EbayTokens::connect(['access_token'=>'old', 'refresh_token'=>'mock-refresh', 'expires_in'=>60]);
            $this->expectException(\App\Services\EbayTokenRejected::class);
            \App\Services\EbayTokens::access();
        } finally {
            EbayOAuth::setFactoryForTests(null);
            self::assertFalse(\App\Services\EbayTokens::renewable());
        }
    }
}
