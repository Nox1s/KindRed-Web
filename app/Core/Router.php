<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, callable $handler): void { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, callable $handler): void { $this->routes['POST'][$path] = $handler; }

    public function dispatch(Request $request, callable $fallback): void
    {
        $handler = $this->routes[$request->method()][$request->path()] ?? null;
        if ($handler !== null) {
            $handler($request);
            return;
        }
        $fallback($request);
    }
}
