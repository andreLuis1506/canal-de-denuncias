<?php

declare(strict_types=1);

namespace Andre\CanalDeDenuncias\Http;

final class Router
{
    /** @var array<string, array<string, callable(Request): JsonResponse>> caminho => método => handler */
    private array $routes = [];

    /**
     * @param callable(Request): JsonResponse $handler
     */
    public function add(string $method, string $path, callable $handler): void
    {
        $method = strtoupper($method);

        $this->routes[$path][$method] = $handler;
    }

    /**
     * @param callable(Request): JsonResponse $handler
     */
    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(Request $request): JsonResponse
    {
        $method = strtoupper($request->method);

        $route = $this->routes[$request->path] ?? null;

        if ($route === null) {
            throw HttpException::notFound('Rota não encontrada');
        }

        $handler = $route[$method] ?? null;

        if ($handler === null) {
            throw HttpException::methodNotAllowed('Método não permitido');
        }

        return $handler($request);
    }
}
