<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method:string,pattern:string,handler:callable|array}> */
    private array $routes = [];

    public function get(string $pattern, callable|array $handler): self
    {
        $this->routes[] = ['method' => 'GET', 'pattern' => $pattern, 'handler' => $handler];
        return $this;
    }

    public function post(string $pattern, callable|array $handler): self
    {
        $this->routes[] = ['method' => 'POST', 'pattern' => $pattern, 'handler' => $handler];
        return $this;
    }

    public function any(string $pattern, callable|array $handler): self
    {
        $this->routes[] = ['method' => 'ANY', 'pattern' => $pattern, 'handler' => $handler];
        return $this;
    }

    public function dispatch(string $method, string $path): mixed
    {
        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== 'ANY' && $route['method'] !== strtoupper($method)) {
                continue;
            }
            $params = $this->match($route['pattern'], $path);
            if ($params !== null) {
                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$class, $action] = $handler;
                    $controller = new $class();
                    $controller->{$action}(...array_values($params));
                } else {
                    $handler(...array_values($params));
                }
                // Controllers suelen ser void; no devolver su retorno (sería null y dispara 404 en index.php).
                return true;
            }
        }

        http_response_code(404);
        return null;
    }

    /**
     * @return array<string,string>|null
     */
    private function match(string $pattern, string $path): ?array
    {
        $pattern = '/' . trim($pattern, '/');
        if ($pattern !== '/') {
            $pattern = rtrim($pattern, '/') ?: '/';
        }

        $paramNames = [];
        $regex = preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', static function (array $m) use (&$paramNames): string {
            $paramNames[] = $m[1];
            return '([^/]+)';
        }, $pattern);

        if ($regex === null) {
            return null;
        }

        $regex = '#^' . $regex . '$#';
        if (!preg_match($regex, $path, $matches)) {
            return null;
        }

        array_shift($matches);
        $out = [];
        foreach ($paramNames as $i => $name) {
            $out[$name] = $matches[$i] ?? '';
        }
        return $out;
    }
}
