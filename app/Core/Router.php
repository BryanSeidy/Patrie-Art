<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int,array{0:string,1:string,2:callable}> */
    private array $routes = [];

    public function add(string $method, string $pattern, callable $handler): void
    {
        $regex = '#^' . preg_replace('#\{([a-z_]+)\}#', '(?P<$1>[a-z0-9\-]+)', $pattern) . '$#i';
        $this->routes[] = [strtoupper($method), $regex, $handler];
    }

    public function dispatch(Request $request): ?Response
    {
        $pathMatched = false;
        foreach ($this->routes as [$method, $regex, $handler]) {
            if (preg_match($regex, $request->path, $m)) {
                $pathMatched = true;
                if ($method === $request->method || ($method === 'GET' && $request->method === 'HEAD')) {
                    $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                    return $handler($request, $params);
                }
            }
        }
        return $pathMatched ? new Response(405, 'Méthode non autorisée', ['Allow' => 'GET, POST', 'Content-Type' => 'text/plain; charset=UTF-8']) : null;
    }
}
