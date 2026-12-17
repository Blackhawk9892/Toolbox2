
<?php

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

$start = microtime(true);

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => 'https://api.openai.com/v1/models',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . OPENAI_API_KEY,
        'Content-Type: application/json'
    ]
]);

$response = curl_exec($ch);

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

$elapsed = round(microtime(true) - $start, 2);

$data = json_decode($response ?: '', true);

$result = [
    'success' => ($httpCode === 200 && is_array($data)),
    'http_code' => $httpCode,
    'connection_time_seconds' => $elapsed,
    'curl_error' => $curlError,
    'php_version' => PHP_VERSION
];

if ($httpCode === 200 && is_array($data)) {

    $result['message'] =
        'OpenAI API connection successful.';

    $result['models_available'] =
        count($data['data'] ?? []);

} else {

    $result['message'] =
        'OpenAI API connection failed.';

    $result['api_error_code'] =
        $data['error']['code'] ?? null;

}

echo json_encode(
    $result,
    JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE
);
