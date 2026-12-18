<?php

namespace Core\App;

use Core\Http\Request;

class App
{
    private static ?self $instance = null;
    
    private function __construct(private readonly BuildOptions $buildOptions) {}
    
    private function __clone() {}

    // add BuildOptions later
    public static function build(BuildOptions $buildOptions): self
    {
        if (self::$instance === null)
            self::$instance = new App($buildOptions);
        
        return self::$instance;
    }

    public function listen(): void
    {
        $request = Request::fromGlobals();
        $moduleRegistry = $this->buildOptions->getModuleRegistryInstance();
        $modules = $moduleRegistry->getModuleInstances();

        foreach ($modules as $module)
        {
            $module->build();
            
            $router = $module->getRouterInstance();

            $router->build();
            
            $routes = $router->getRoutes();

            $routes->build();

            $listedRoutes = $routes->getListByMethod($request->getMethod());

            foreach ($listedRoutes as $route)
            {
                echo $route->getMethod()->value . ' ' . $route->getPath() . '<br>';
            }
        }
    }
}
