<?php

use App\Core\Database;
use App\Core\Lang;
use App\Models\PasswordReset;
use App\Models\User;
use App\Services\HttpClientInterface;
use App\Services\HttpResponse;
use App\Services\MailService;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    public function test_reset_link_is_localized_and_works_once(): void
    {
        $messages = [];
        $http = $this->createMock(HttpClientInterface::class);
        $http->method('post')->willReturnCallback(static function ($url, $body) use (&$messages) {
            $messages[] = $body;
            return new HttpResponse(201);
        });
        $mailer = new MailService($http);

        foreach (['fr' => 'Réinitialiser le mot de passe', 'en' => 'Reset password'] as $language => $subject) {
            Lang::set($language);
            $email = "reset-$language@example.invalid";
            $userId = User::create($email, 'original-test-password', 'Demo', 'D&G');
            $token = PasswordReset::issue($userId);

            $this->assertNotNull($token);
            $this->assertNull(PasswordReset::issue($userId));
            $this->assertSame($userId, PasswordReset::validUser($token));
            $this->assertTrue($mailer->sendPasswordReset($email, $token));
            $message = end($messages);
            $this->assertStringStartsWith($subject, $message['subject']);
            $this->assertStringContainsString("/$language/compte/reinitialiser?token=$token", $message['htmlContent']);
            $this->assertStringContainsString('logo-dg.png', $message['htmlContent']);

            $this->assertTrue(PasswordReset::consume($token, 'updated-test-password'));
            $this->assertFalse(PasswordReset::consume($token, 'replayed-test-password'));
            $this->assertTrue(password_verify('updated-test-password', User::find($userId)['password_hash']));
        }
    }

    public function test_expired_reset_link_cannot_change_a_password(): void
    {
        $userId = User::create('expired@example.invalid', 'original-test-password', 'Demo', 'D&G');
        $token = PasswordReset::issue($userId);
        Database::connection()->prepare('UPDATE password_resets SET expires_at = NOW() - INTERVAL 1 SECOND WHERE user_id = ?')
            ->execute([$userId]);

        $this->assertNull(PasswordReset::validUser($token));
        $this->assertFalse(PasswordReset::consume($token, 'updated-test-password'));
        $this->assertTrue(password_verify('original-test-password', User::find($userId)['password_hash']));
    }
}
