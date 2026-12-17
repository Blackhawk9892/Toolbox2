<?php

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

try {

    require_once __DIR__ . '/config.php';

    echo json_encode([
        'success' => true,
        'message' => 'Configuration loaded successfully.',
        'api_key_defined' => defined('OPENAI_API_KEY'),
        'curl_available' => function_exists('curl_init'),
        'mysqli_available' => extension_loaded('mysqli'),
        'php_version' => PHP_VERSION
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Configuration failed. Check PHP error log.'
    ]);
}