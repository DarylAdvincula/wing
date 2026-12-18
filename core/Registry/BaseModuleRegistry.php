<?php

namespace Core\Registry;

use Core\Module\BaseModule;

abstract class BaseModuleRegistry
{
    /** @return list<string> */
    abstract public function getModules(): array;

    /** @return list<BaseModule> */
    public function getModuleInstances(): array
    {
        return array_values(
            array_map(
                fn(string $module): BaseModule => new $module(),
                $this->getModules()
            )
        );
    }
}