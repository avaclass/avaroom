<?php
declare(strict_types=1);
namespace AVClass\Core;
final class Router {
    private array $routes = [];
    public function get(string $path, callable $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->add('POST', $path, $handler); }
    public function add(string $method, string $path, callable $handler): void { $this->routes[strtoupper($method)][$this->normalize($path)] = $handler; }
    public function dispatch(string $method, string $uri): void {
        $path = $this->normalize(parse_url($uri, PHP_URL_PATH) ?: '/');
        $handler = $this->routes[strtoupper($method)][$path] ?? null;
        if (!$handler) { http_response_code(404); echo '404 - Page not found'; return; }
        $handler();
    }
    private function normalize(string $path): string { $p = '/' . trim($path, '/'); return $p === '/' ? '/' : $p; }
}
