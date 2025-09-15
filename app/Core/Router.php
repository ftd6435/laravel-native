<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable|array $handler, array $middlewares = []): void
    {
        $regex = '#^'.preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', rtrim($path, '/')).'$#';
        $this->routes[] = compact('method', 'regex', 'handler', 'middlewares');
    }

    public function get(string $path, callable|array $handler, array $middlewares = []): void
    {
        $this->add('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, callable|array $handler, array $middlewares = []): void
    {
        $this->add('POST', $path, $handler, $middlewares);
    }

    public function put(string $path, callable|array $handler, array $middlewares = []): void
    {
        $this->add('PUT', $path, $handler, $middlewares);
    }

    public function delete(string $path, callable|array $handler, array $middlewares = []): void
    {
        $this->add('DELETE', $path, $handler, $middlewares);
    }

    public function dispatch(Request $req, Response $res)
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $req->method) {
                continue;
            }
            if (preg_match($route['regex'], $req->path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Run middlewares
                if (!empty($route['middlewares'])) {
                    foreach ($route['middlewares'] as $middleware) {
                        if (is_callable($middleware)) {
                            $middleware($req, $res);
                        }
                    }
                }

                $handler = $route['handler'];

                if (is_array($handler)) {
                    [$class, $method] = $handler;
                    $instance = is_string($class) ? new $class() : $class;

                    // Use reflection to detect parameter types
                    $reflection = new \ReflectionMethod($instance, $method);
                    $args = [];

                    foreach ($reflection->getParameters() as $param) {
                        $type = $param->getType();
                        $name = $param->getName();

                        if ($type && $type instanceof \ReflectionNamedType) {
                            $typeName = $type->getName();

                            if ($typeName === Request::class) {
                                $args[] = $req;
                            } elseif ($typeName === Response::class) {
                                $args[] = $res;
                            } elseif (isset($params[$name])) {
                                // Match named route param (e.g., {id})
                                $args[] = $params[$name];
                            } else {
                                // Default null if not found
                                $args[] = null;
                            }
                        } elseif (isset($params[$name])) {
                            $args[] = $params[$name];
                        } else {
                            $args[] = null;
                        }
                    }

                    return $reflection->invokeArgs($instance, $args);
                }

                // Closure handler
                return $handler($req, $res, $params);
            }
        }

        $res->json(['error' => 'Not found'], 404);
    }
}
