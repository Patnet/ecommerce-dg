<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Services\HttpClientInterface;
use App\Services\HttpResponse;
use App\Services\MailService;
use App\Services\OrderService;
use Tests\TestCase;

class MailServiceTest extends TestCase
{
    public function test_send_order_confirmation_calls_brevo_with_order_details(): void
    {
        $productId = $this->seedProduct();
        $variantId = $this->seedVariant($productId, stockQty: 5);
        $cartId = Cart::createForSession('sess-mail');
        CartItem::create($cartId, $productId, $variantId, 1);
        $orderId = OrderService::createPendingOrder(Cart::findById($cartId));

        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with(
                'https://api.brevo.com/v3/smtp/email',
                $this->callback(fn (array $body) => $body['to'][0]['email'] === 'grace@example.test')
            )
            ->willReturn(new HttpResponse(201));

        $mail = new MailService($http);

        $this->assertTrue($mail->sendOrderConfirmation($orderId, 'grace@example.test'));
    }

    public function test_send_contact_message_emails_the_shop_with_sender_as_reply_to(): void
    {
        $http = $this->createMock(HttpClientInterface::class);
        $http->expects($this->once())
            ->method('post')
            ->with(
                'https://api.brevo.com/v3/smtp/email',
                $this->callback(function (array $body) {
                    return $body['to'][0]['email'] === 'shop@example.test'
                        && $body['replyTo']['email'] === 'customer@example.test'
                        && str_contains($body['htmlContent'], 'Jane Doe')
                        && str_contains($body['htmlContent'], 'Hello there');
                })
            )
            ->willReturn(new HttpResponse(201));

        $mail = new MailService($http);

        $this->assertTrue($mail->sendContactMessage(
            'Jane Doe',
            'customer@example.test',
            '07000000000',
            'Hello there',
            'shop@example.test'
        ));
    }
}
