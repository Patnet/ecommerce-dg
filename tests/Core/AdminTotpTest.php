<?php

use App\Core\AdminTotp;
use PHPUnit\Framework\TestCase;

class AdminTotpTest extends TestCase
{
    public function test_totp_matches_the_sha1_vector_from_rfc_6238(): void
    {
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
        $this->assertSame(1, AdminTotp::matchingStep($secret, '287082', 59));
        $this->assertNull(AdminTotp::matchingStep($secret, '287082', 120));
        $this->assertNull(AdminTotp::matchingStep($secret, '28708x', 59));
    }
}
