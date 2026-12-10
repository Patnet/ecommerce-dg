<?php

use App\Core\Response;
use PHPUnit\Framework\TestCase;

class ResponseTest extends TestCase
{
    public function test_redirect_sets_location_header_and_302_status(): void
    {
        $response = Response::redirect('/compte');

        $this->assertSame(302, $response->status());
        $this->assertSame('/compte', $response->header('Location'));
    }

    public function test_redirect_accepts_custom_status(): void
    {
        $response = Response::redirect('/compte', 303);

        $this->assertSame(303, $response->status());
    }
}
