<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$router = require 'bootstrap/app.php';

$request = Illuminate\Http\Request::capture();

$response = $router->dispatch($request);

$response->send();
