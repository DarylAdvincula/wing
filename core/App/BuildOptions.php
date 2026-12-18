<?php

namespace Core\App;

use Registry\Module\ModuleRegistry;

/**
 * TODO (ordered)
 * [ ] Create app's CLI
 * [ ] Implement custom host and port for serving
 */

class BuildOptions
{
    public function __construct(
        private string $moduleRegistry,
        private string $host = "localhost",
        private string $port = "8000"
    ) {}

    public function getModuleRegistry(): string
    {
        return $this->moduleRegistry;
    }
    
    public function getModuleRegistryInstance(): ModuleRegistry
    {
        return new $this->moduleRegistry();
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getPort(): string
    {
        return $this->port;
    }
}
