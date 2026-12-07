<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/core/Router.php';

$router = new Router();
$router->handleRequest();