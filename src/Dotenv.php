<?php

namespace Denkaviart\Dotenv;

class Dotenv
{
    protected array $data = [];

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $_ENV[$key] ?? getenv($key) ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }
}