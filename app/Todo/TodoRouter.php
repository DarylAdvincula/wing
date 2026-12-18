<?php

namespace App\Todo;

use Core\Module\BaseRouter;
use Core\Routing\Routes;

class TodoRouter extends BaseRouter
{
    protected function define(Routes $routes): void
    {
        $routes->setPrefix("/todo");
        
        $routes->group("/v1", function(Routes $routes)
        {
           $routes->get("/", "index");
        });
    }
}