<?php

namespace Core\Http;

class Request
{
    private function __construct(
        private RequestMethod $method,
        private string $uri,
    ) {}
    
    public static function fromGlobals(): self
    {
        $method = RequestMethod::from(strtolower($_SERVER["REQUEST_METHOD"]));
        $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        return new self($method, $uri);
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getMethod(): RequestMethod
    {
        return $this->method;
    }
}
