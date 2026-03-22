<?php

use Illuminate\Container\Container;
use Illuminate\Routing\Router;
use Illuminate\Events\Dispatcher;

$container = new Container();

$router = new Router(new Dispatcher($container), $container);

require __DIR__.'/../routes/api.php';

return $router;