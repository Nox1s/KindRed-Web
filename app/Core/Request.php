<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        private string $method,
        private string $path,
        private array $query,
        private array $post,
        private string $ip
    ) {}

    public static function capture(): self
    {
        $parsed = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $norm = '/' . trim($parsed, '/');
        if ($norm !== '/') {
            $norm = rtrim($norm, '/');
        }
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            $norm,
            $_GET,
            $_POST,
            is_string($ip) ? $ip : '127.0.0.1'
        );
    }

    public function method(): string { return $this->method; }
    public function path(): string { return $this->path; }
    public function ip(): string { return $this->ip; }
    public function query(string $key, mixed $default = null): mixed { return $this->query[$key] ?? $default; }
    public function input(string $key, mixed $default = null): mixed { return $this->post[$key] ?? $default; }
    public function str(string $key, string $default = ''): string
    {
        $val = $this->post[$key] ?? $default;
        return is_string($val) ? trim($val) : $default;
    }
    public function bool(string $key): bool
    {
        return !empty($this->post[$key]) && $this->post[$key] !== '0' && $this->post[$key] !== 'false';
    }
}
