<?php

namespace App\Core;

class Request
{
    private array $headersByLowerName = [];

    private function __construct(
        private string $method,
        private string $path,
        private array $query = [],
        private array $body = [],
        private array $headers = []
    ) {
        foreach ($headers as $name => $value) {
            $this->headersByLowerName[strtolower($name)] = $value;
        }
    }

    public static function fromGlobals(): self
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace('_', '-', substr($key, 5));
                $headers[$name] = $value;
            }
        }

        return new self(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            $path,
            $_GET ?? [],
            $_POST ?? [],
            $headers
        );
    }

    public static function fromArray(string $method, string $path, array $query = [], array $body = [], array $headers = []): self
    {
        return new self($method, $path, $query, $body, $headers);
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $default;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function header(string $name): ?string
    {
        return $this->headersByLowerName[strtolower($name)] ?? null;
    }

    public function isAjax(): bool
    {
        return $this->header('X-Requested-With') === 'XMLHttpRequest';
    }

    public static function rawBody(): string
    {
        return (string) file_get_contents('php://input');
    }
}
