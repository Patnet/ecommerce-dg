<?php

use App\Core\Auth;
use App\Models\User;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_attempt_regenerates_session_id_on_success(): void
    {
        User::create('grace@example.test', 'correct-password', 'Grace', 'D');
        \App\Core\Session::start();
        $before = session_id();
        $this->assertTrue(Auth::attempt('grace@example.test', 'correct-password'));
        $this->assertNotSame($before, session_id());
        $this->assertTrue(Auth::check());
    }

    public function test_attempt_fails_with_wrong_password_and_is_recorded(): void
    {
        User::create('grace2@example.test', 'correct-password', 'Grace', 'D');
        $this->assertFalse(Auth::attempt('grace2@example.test', 'wrong'));
        $this->assertFalse(Auth::check());

        $count = \App\Core\Database::connection()
            ->query("SELECT COUNT(*) FROM login_attempts WHERE email = 'grace2@example.test'")
            ->fetchColumn();
        $this->assertSame(1, $count);
    }

    public function test_attempt_is_blocked_after_too_many_failures_even_with_correct_password(): void
    {
        User::create('grace4@example.test', 'correct-password', 'Grace', 'D');

        for ($i = 0; $i < 5; $i++) {
            Auth::attempt('grace4@example.test', 'wrong');
        }

        $this->assertFalse(Auth::attempt('grace4@example.test', 'correct-password'));
        $this->assertFalse(Auth::check());
    }

    public function test_registration_also_regenerates_session_id(): void
    {
        \App\Core\Session::start();
        $before = session_id();
        $id = User::create('grace3@example.test', 'correct-password', 'Grace', 'D');
        Auth::loginAs($id);
        $this->assertNotSame($before, session_id());
        $this->assertTrue(Auth::check());
    }

    public function test_safe_redirect_target_accepts_local_path(): void
    {
        $this->assertSame('/commande', Auth::safeRedirectTarget('/commande'));
    }

    public function test_safe_redirect_target_rejects_protocol_relative_url(): void
    {
        $this->assertSame('/compte', Auth::safeRedirectTarget('//evil.test'));
    }

    public function test_safe_redirect_target_rejects_absolute_url(): void
    {
        $this->assertSame('/compte', Auth::safeRedirectTarget('https://evil.test'));
    }

    public function test_safe_redirect_target_rejects_path_without_leading_slash(): void
    {
        $this->assertSame('/compte', Auth::safeRedirectTarget('evil.test'));
    }

    public function test_safe_redirect_target_returns_custom_default_when_null(): void
    {
        $this->assertSame('/boutique', Auth::safeRedirectTarget(null, '/boutique'));
    }
}
