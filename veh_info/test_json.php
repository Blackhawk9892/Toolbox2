<?php

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'message' => 'PHP is working correctly.',
    'php_version' => PHP_VERSION
]);

exit;