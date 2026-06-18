 <?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

$config = require_once __DIR__ . '/../app/config/config.php';

use Wissal\UrlShortener\Helpers\Router;

$router = new Router($config);
$router->handle($_GET['url'] ?? '/');