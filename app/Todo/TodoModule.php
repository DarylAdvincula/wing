<?php

namespace App\Todo;

use Core\Module\BaseModule;

class TodoModule extends BaseModule
{
    public function define(): void
    {
        $this->controller(TodoController::class);
        $this->router(TodoRouter::class);
    }
}
