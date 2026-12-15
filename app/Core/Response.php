<?php

namespace App\Core;

class Response
{
    private function __construct(
        private string $body,
        private int $status = 200,
        private array $headers = [],
        private ?string $downloadPath = null
    ) {
    }

    public static function html(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    public static function xml(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    public static function json(array $data, int $status = 200): self
    {
        return new self((string) json_encode($data), $status, ['Content-Type' => 'application/json; charset=utf-8']);
    }

    public static function download(string $path, string $filename): self
    {
        return new self('', 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . basename($filename) . '"',
            'Cache-Control' => 'private, no-store',
        ], $path);
    }

    public static function notFound(): self
    {
        return self::html('', 404);
    }

    public static function redirect(string $location, int $status = 302): self
    {
        return new self('', $status, ['Location' => $location]);
    }

    public function body(): string
    {
        return $this->body;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function header(string $name): ?string
    {
        return $this->headers[$name] ?? null;
    }

    public function withHeader(string $name, string $value): self
    {
        $response = clone $this;
        $response->headers[$name] = $value;
        return $response;
    }

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }
        if ($this->downloadPath !== null) {
            readfile($this->downloadPath);
        } else {
            echo $this->body;
        }
    }
}
