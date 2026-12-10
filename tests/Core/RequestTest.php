<?php

use App\Core\Request;
use PHPUnit\Framework\TestCase;

class RequestTest extends TestCase
{
    public function test_is_ajax_is_false_without_the_xhr_header(): void
    {
        $request = Request::fromArray('POST', '/panier/ajouter');

        $this->assertFalse($request->isAjax());
    }

    public function test_is_ajax_is_true_with_the_xhr_header(): void
    {
        $request = Request::fromArray('POST', '/panier/ajouter', [], [], ['X-Requested-With' => 'XMLHttpRequest']);

        $this->assertTrue($request->isAjax());
    }
}
