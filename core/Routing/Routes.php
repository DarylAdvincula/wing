<?php

namespace Core\Routing;

use Core\Http\RequestMethod;
use RuntimeException;

/**
 * TODO
 * [ ] Trailing slash normalization within path segments ("/api///todo" is still unhandled)
 */

class Routes
{
    private array $all = [
        RequestMethod::GET->value => [],
        RequestMethod::POST->value => [],
        RequestMethod::PUT->value => [],
        RequestMethod::PATCH->value => [],
        RequestMethod::DELETE->value => [],
    ];

    /** @var list<Routes> */
    private array $groups = [];

    public function __construct(
        private readonly string $controller,
        private string $prefix = '/',
        private ?Routes $root = null
    )
    {
        if ($this->root === null)
            $this->root = $this;
    }

    private static function normalizePrefix(string $prefix): string
    {
        return '/' . trim($prefix, '/');
    }

    private function resolvePath(string $path): string
    {
        return rtrim(self::normalizePrefix($this->prefix), '/') . '/' . trim($path, '/');
    }

    public function setPrefix(string $prefix): void
    {
        $this->prefix = self::normalizePrefix($prefix);
    }

    public function getPrefix(): string
    {
        return $this->prefix;
    }

    public function getIsGrouped(): bool
    {
        return $this->root !== null;
    }

    private function add(
        RequestMethod $method,
        string $path,
        string $action,
    ): Route
    {
        $newRoute = new Route(
            $this->controller,
            $action,
            $method,
            $this->resolvePath($path)
        );
        $this->all[$method->value][] = $newRoute;
        return $newRoute;
    }

    public function get(string $path, string $action): Route
    {
        return $this->add(
            RequestMethod::GET,
            $path,
            $action
        );
    }

    public function post(string $path, string $action): Route
    {
        return $this->add(
            RequestMethod::POST,
            $path,
            $action
        );
    }

    public function put(string $path, string $action): Route
    {
        return $this->add(
            RequestMethod::PUT,
            $path,
            $action
        );
    }

    public function patch(string $path, string $action): Route
    {
        return $this->add(
            RequestMethod::PATCH,
            $path,
            $action
        );
    }

    public function delete(string $path, string $action): Route
    {
        return $this->add(
            RequestMethod::DELETE,
            $path,
            $action
        );
    }

    public function mergeTo(Routes $routes): void
    {
        $methods = [
            RequestMethod::GET->value,
            RequestMethod::POST->value,
            RequestMethod::PUT->value,
            RequestMethod::PATCH->value,
            RequestMethod::DELETE->value,
        ];
    
        foreach ($methods as $method)
        {
            $existingPaths = array_fill_keys(
                array_map(
                    fn(Route $route): string => $route->getPath(),
                    $routes->all[$method]
                ),
                true
            );
    
            $duplicateRoutes = array_filter(
                $this->all[$method],
                fn(Route $route): bool => isset($existingPaths[$route->getPath()])
            );
    
            if ($duplicateRoutes !== [])
            {
                $duplicateRoutePaths = implode(", ", array_map(
                    fn(Route $route): string => $route->getMethod()->value . ' ' . $route->getPath(),
                    $duplicateRoutes
                ));
                throw new RuntimeException("Duplicate routes detected: {$duplicateRoutePaths}");
            }
        }
    
        foreach ($methods as $method)
        {
            $routes->all[$method] = array_merge(
                $routes->all[$method],
                $this->all[$method]
            );
        }
    }

    /** @param callable(Routes): void $callback */
    public function group(string $prefix, callable $callback): void
    {
        $newRoutes = new Routes(
            $this->controller,
            $this->getPrefix() . '/' . trim($prefix, '/'),
            $this->root ?? $this
        );
        $callback($newRoutes);
        
        $this->groups[] = $newRoutes;
    }

    /**
     * Builds the routes instance by recursively merging its grouped routes into its own
     */
    public function build(): void
    {
        foreach ($this->groups as $group)
        {
            $group->build();
            $group->mergeTo($this);
        }
    }

    /** @return list<Route> */
    public function getListByMethod(RequestMethod $requestMethod): array
    {
        return $this->all[$requestMethod->value];
    }

    /**
     * Get complete routes list for every method including grouped routes' routes lists.
     * Will be used on looking for the correct module for the request.
     * 
     * Strategy:
     * If the request uri starts with "/todo", the search result would be
     * [
     *     "todo" => [
     *         "get" => [ Route(...) ],
     *         ... 
     *     ]
     * ]
     * 
     * Example return value:
     * [
     *     0 => "todo",
     *     1 => [
     *         "get" => [ Route(...) ],
     *         ...
     *     ]
     * ]
     * @return array{0: string, 1: array<string, list<Route>>} 
     */
    public function getAsSearchable(): array
    {
        $rootPrefix = $this->root?->getPrefix();
        return [trim($rootPrefix, '/'), $this->all];
    }
}
