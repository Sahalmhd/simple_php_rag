<?php
$router->post('/chat', 'App\Controllers\ChatController@ask');
$router->post('/documents', 'App\Controllers\DocumentController@store');