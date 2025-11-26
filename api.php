<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Server configuration error: Dependencies not installed. Run: composer install',
        'timestamp' => time()
    ]);
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use WeatherApi\Services\WeatherService;
use WeatherApi\Validators\RequestValidator;
use WeatherApi\Clients\WeatherApiClient;
use WeatherApi\Services\DateTimeConverter;
use WeatherApi\Services\TemperatureAggregator;

try {
    $validator = new RequestValidator();
    $apiClient = new WeatherApiClient();
    $dateConverter = new DateTimeConverter();
    $aggregator = new TemperatureAggregator();
    
    $weatherService = new WeatherService(
        $validator,
        $apiClient,
        $dateConverter,
        $aggregator
    );
    
    $params = $_GET;
    
    $response = $weatherService->processRequest($params);
    
    http_response_code($response->isSuccess() ? 200 : 400);
    
    echo $response->toJson();
    
} catch (Exception $e) {
    http_response_code(500);
    
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error: ' . $e->getMessage(),
        'timestamp' => time()
    ]);
}
