<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

$configPath = BASE_PATH . '/config.php';
if (!is_file($configPath)) {
    http_response_code(500);
    exit('Instabam is not configured yet. Copy config.example.php to config.php and update the local settings.');
}

$config = require $configPath;
if (!is_array($config)) {
    throw new RuntimeException('The application configuration must return an array.');
}

date_default_timezone_set('Asia/Manila');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

require_once BASE_PATH . '/app/helpers/escape.php';
require_once BASE_PATH . '/app/helpers/security.php';
