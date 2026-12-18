<?php

namespace Core\Module;

/**
 * IMPORTANT: Calling build() is required to call all accessor methods safely
 */
abstract class BaseModule
{
    /** @var class-string<BaseController> */
    private string $controller;

    /** @var class-string<BaseRouter> */
    private string $router;
    
    private bool $defined = false;

    abstract protected function define(): void;

    protected function controller(string $controller): void
    {
        $this->controller = $controller;
    }

    protected function router(string $router): void
    {
        $this->router = $router;
    }

    /** @return class-string<BaseController> */
    public function getController(): string
    {
        $this->build();
        return $this->controller;
    }

    /** @return class-string<BaseRouter> */
    public function getRouter(): string
    {
        $this->build();
        return $this->router;
    }

    public function getControllerInstance(): BaseController
    {
        $this->build();
        return new $this->controller();
    }

    public function getRouterInstance(): BaseRouter
    {
        $this->build();
        $router = $this->getRouter();
        return $router::fromController($this->controller);
    }

    public function build(): void
    {
        if ($this->defined)
            return;

        $this->define();
        $this->defined = true;
    }
}
