<?php

namespace App\Services;

class HttpResponse
{
    public function __construct(private int $status)
    {
    }

    public function status(): int
    {
        return $this->status;
    }
}
