<?php

namespace App\Services;

interface HttpClientInterface
{
    public function post(string $url, array $body, array $headers = []): HttpResponse;
}
