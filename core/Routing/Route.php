<?php

namespace Core\Routing;

use Core\Http\RequestMethod;

class Route
{
    /** @var array<string, ParamType> */
    private array $pathParams = [];

    /** @var array<string, ParamType> */
    private array $queryParams = [];
    
    public function __construct(
        private readonly string $controller,
        private readonly string $action,
        private readonly RequestMethod $method,
        private readonly string $path,
    ) {}

    public function getController(): string
    {
        return $this->controller;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getMethod(): RequestMethod
    {
        return $this->method;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    /** @return array<string, ParamType> */
    public function getPathParams(): array
    {
        return $this->pathParams;
    }

    /** @return array<string, ParamType> */
    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    /** @param array<string, ParamType> $pathParams */
    public function setPathParams(array $pathParams): self
    {
        $this->pathParams = $pathParams;
        return $this;
    }

    /** @param array<string, ParamType> $queryParams */
    public function setQueryParams(array $queryParams): self
    {
        $this->queryParams = $queryParams;
        return $this;
    }
}
