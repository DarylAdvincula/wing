<?php

require __DIR__ . "/../vendor/autoload.php";

use Core\App\App;
use Core\App\BuildOptions;
use Registry\Module\ModuleRegistry;

App::build(new BuildOptions(ModuleRegistry::class))->listen();
