<?php

use eftec\bladeone\BladeOne;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

// The original coursework used a provided MVC routing script. This entry point
// keeps its front-controller pattern and restricts dispatch to explicit routes.
require_once dirname(__DIR__) . '/vendor/autoload.php';

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'use_strict_mode' => true,
]);

function connectdb(): mysqli
{
    $config = require dirname(__DIR__) . '/config/db.php';
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli($config['host'], $config['user'], $config['password'], $config['database'], $config['port']);
    $db->set_charset('utf8mb4');
    return $db;
}

function view(string $name, array $data = []): string
{
    $root = dirname(__DIR__);
    $blade = new BladeOne($root . '/views', $root . '/storage/cache', BladeOne::MODE_AUTO);
    return $blade->run($name, $data + ['userName' => $_SESSION['user_name'] ?? null, 'csrf' => csrf_token()]);
}

function logger(): Logger
{
    static $logger = null;
    if ($logger === null) {
        $logger = new Logger('emensa');
        $logger->pushHandler(new StreamHandler(dirname(__DIR__) . '/storage/logs/emensa.log', Logger::INFO));
    }
    return $logger;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

$routes = require dirname(__DIR__) . '/routes/web.php';
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$route = $routes[$method][$path] ?? null;

if ($route === null) {
    $knownPath = array_key_exists($path, $routes['GET']) || array_key_exists($path, $routes['POST']);
    http_response_code($knownPath ? 405 : 404);
    echo $knownPath ? 'Method not allowed' : 'Page not found';
    exit;
}

if ($method === 'POST' && (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf_token(), $_POST['csrf']))) {
    http_response_code(403);
    exit('Invalid form token. Reload the page and try again.');
}

try {
    [$controller, $action] = $route;
    require_once dirname(__DIR__) . '/controllers/' . $controller . '.php';
    echo (new $controller())->$action();
} catch (Throwable $exception) {
    logger()->error('Request failed', ['exception_type' => get_class($exception)]);
    http_response_code(500);
    echo 'The application could not complete this request. Check the database configuration and logs.';
}
