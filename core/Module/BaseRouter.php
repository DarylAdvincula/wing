<?php

namespace Core\Module;

use Core\Routing\Routes;

/**
 * IMPORTANT: Calling build() is required to call all accessor methods safely
 */
abstract class BaseRouter
{   
    private bool $isDefined = false;
    
    public function __construct(private Routes $routes)
    {
        $this->routes = $routes;
    }

    public static function fromController(string $controller): static
    {
        return new static(new Routes($controller));
    }

    abstract protected function define(Routes $routes): void;

    public function getRoutes(): Routes
    {
        return $this->routes;
    }

    public function build(): void
    {
        if ($this->isDefined)
            return;

        $this->define($this->routes);
        $this->isDefined = true;
    }
}