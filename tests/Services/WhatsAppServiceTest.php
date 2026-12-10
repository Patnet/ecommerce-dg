<?php

use App\Services\HttpClientInterface;
use App\Services\HttpResponse;
use App\Services\WhatsAppService;
use Tests\TestCase;

class WhatsAppServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        putenv('ULTRAMSG_INSTANCE_ID');
        putenv('ULTRAMSG_TOKEN');
        parent::tearDown();
    }

    public function test_is_not_configured_when_credentials_are_missing(): void
    {
        putenv('ULTRAMSG_INSTANCE_ID');
        putenv('ULTRAMSG_TOKEN');

        $this->assertFalse(WhatsAppService::make()->isConfigured());
    }

    public function test_is_configured_when_credentials_are_present(): void
    {
        putenv('ULTRAMSG_INSTANCE_ID=instance123');
        putenv('ULTRAMSG_TOKEN=tok123');

        $this->assertTrue(WhatsAppService::make()->isConfigured());
    }

    public function test_send_product_inquiry_posts_form_encoded_to_ultramsg_with_digits_only_phone(): void
    {
        putenv('ULTRAMSG_INSTANCE_ID=instance123');
        putenv('ULTRAMSG_TOKEN=tok123');

        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('postForm')
            ->with(
                'https://api.ultramsg.com/instance123/messages/chat',
                $this->callback(function (array $body) {
                    return $body['to'] === '447466548996'
                        && $body['token'] === 'tok123'
                        && str_contains($body['body'], 'Jane')
                        && str_contains($body['body'], 'Handmade Mug');
                })
            )
            ->willReturn(new HttpResponse(200));

        $service = new WhatsAppService($http);

        $this->assertTrue($service->sendProductInquiry('Jane', '+44 7466 548 996', 'Handmade Mug'));
    }

    public function test_send_product_inquiry_returns_false_when_not_configured(): void
    {
        putenv('ULTRAMSG_INSTANCE_ID');
        putenv('ULTRAMSG_TOKEN');

        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('postForm');

        $service = new WhatsAppService($http);

        $this->assertFalse($service->sendProductInquiry('Jane', '+447466548996', 'Handmade Mug'));
    }

    public function test_fallback_link_opens_wa_me_to_shop_number_with_prefilled_message(): void
    {
        $service = WhatsAppService::make();

        $link = $service->fallbackLink('+44 7466 548996', 'Jane', 'Handmade Mug');

        $this->assertStringStartsWith('https://wa.me/447466548996?text=', $link);
        $this->assertStringContainsString(rawurlencode('Jane'), $link);
        $this->assertStringContainsString(rawurlencode('Handmade Mug'), $link);
    }
}
