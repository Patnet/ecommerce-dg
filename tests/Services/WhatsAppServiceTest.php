<?php

use App\Core\Lang;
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

    public function test_send_product_share_posts_form_encoded_to_ultramsg_with_digits_only_phone(): void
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
                        && $body['body'] === "Handmade Mug\n" . config('app.url') . '/en/produit/handmade-mug';
                })
            )
            ->willReturn(new HttpResponse(200));

        $service = new WhatsAppService($http);

        Lang::set('en');
        $this->assertTrue($service->sendProductShare('447466548996', ['name' => 'Handmade Mug', 'slug' => 'handmade-mug']));
    }

    public function test_send_product_share_returns_false_when_not_configured(): void
    {
        putenv('ULTRAMSG_INSTANCE_ID');
        putenv('ULTRAMSG_TOKEN');

        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->never())->method('postForm');

        $service = new WhatsAppService($http);

        $this->assertFalse($service->sendProductShare('447466548996', ['name' => 'Handmade Mug', 'slug' => 'handmade-mug']));
    }

    public function test_share_link_opens_whatsapp_with_product_and_localized_url(): void
    {
        Lang::set('fr');
        try {
            $link = WhatsAppService::shareLink(['name' => 'Tasse', 'slug' => 'tasse']);
            $this->assertSame(
                'https://wa.me/?text=' . rawurlencode("Tasse\n" . config('app.url') . '/fr/produit/tasse'),
                $link
            );
        } finally {
            Lang::set('en');
        }
    }
}
