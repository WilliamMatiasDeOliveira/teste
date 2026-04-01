<?php
declare(strict_types=1);

use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$route = new Router();
$route->run();