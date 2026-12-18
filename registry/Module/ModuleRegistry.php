<?php

namespace Registry\Module;

use App\Todo\TodoModule;
use Core\Registry\BaseModuleRegistry;

class ModuleRegistry extends BaseModuleRegistry
{
    /** @return list<string> */
    public function getModules(): array
    {
        return [
            TodoModule::class,
        ];
    }
}
