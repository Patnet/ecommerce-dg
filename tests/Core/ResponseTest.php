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

    public function test_json_encodes_the_array_and_sets_the_content_type(): void
    {
        $response = Response::json(['success' => true, 'cartCount' => 3]);

        $this->assertSame(200, $response->status());
        $this->assertSame('application/json; charset=utf-8', $response->header('Content-Type'));
        $this->assertSame(['success' => true, 'cartCount' => 3], json_decode($response->body(), true));
    }

    public function test_json_accepts_a_custom_status(): void
    {
        $response = Response::json(['success' => false], 422);

        $this->assertSame(422, $response->status());
    }
}
