<?php

namespace App\Core;

class Router
{
    /** @var array<string, array<string, string>> */
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $path = trim($path, '/');

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $regex = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $pattern);
            if (preg_match('#^' . $regex . '$#', $path, $matches)) {
                array_shift($matches);
                [$class, $action] = explode('@', $handler);
                $controller = "App\\Controllers\\{$class}";
                (new $controller)->{$action}(...$matches);
                return;
            }
        }

        http_response_code(404);
        (new \App\Controllers\HomeController)->notFound();
    }
}
