<?php

use App\Core\Csrf;
use Tests\TestCase;

class CsrfTest extends TestCase
{
    public function test_token_is_stable_within_session_and_verifies(): void
    {
        $t1 = Csrf::token();
        $t2 = Csrf::token();
        $this->assertSame($t1, $t2);
        $this->assertTrue(Csrf::verify($t1));
        $this->assertFalse(Csrf::verify('wrong-token'));
    }
}
