<?php
require __DIR__ . '/vendor/autoload.php';

// CORS Middleware
Flight::before('start', function() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }
});

// GET /modules/@moduleId/lights/status
Flight::route('GET /modules/@moduleId/lights/status', function($moduleId) {
    getLightStatus((int)$moduleId);
});

// POST /modules/@moduleId/lights/toggle
Flight::route('POST /modules/@moduleId/lights/toggle', function($moduleId) {
    toggleLight((int)$moduleId);
});

// PUT /modules/@moduleId/lights/brightness
Flight::route('PUT /modules/@moduleId/lights/brightness', function($moduleId) {
    setBrightness((int)$moduleId);
});

// PUT /modules/@moduleId/lights/color
Flight::route('PUT /modules/@moduleId/lights/color', function($moduleId) {
    setColor((int)$moduleId);
});

// 404 Handler
Flight::map('notFound', function() {
    Flight::json(['error' => 'Not found'], 404);
});

Flight::start();

function getLightStatus($moduleId) {
    $colors = ['#FFFFFF', '#FF0000', '#00FF00', '#0000FF', '#FFFF00', '#FF00FF', '#00FFFF'];

    $response = [
        'module_id' => $moduleId,
        'color' => $colors[array_rand($colors)],
        'brightness' => rand(0, 100),
        'is_connected' => (bool)rand(0, 1),
        'updated_at' => date('Y-m-d\TH:i:s\Z')
    ];

    Flight::json($response);
}

function toggleLight($moduleId) {
    $input = Flight::request()->data;
    $isConnected = $input->is_connected ?? (bool)rand(0, 1);

    $colors = ['#FFFFFF', '#FF0000', '#00FF00', '#0000FF', '#FFFF00', '#FF00FF', '#00FFFF'];

    $response = [
        'module_id' => $moduleId,
        'color' => $colors[array_rand($colors)],
        'brightness' => rand(0, 100),
        'is_connected' => $isConnected,
        'updated_at' => date('Y-m-d\TH:i:s\Z')
    ];

    Flight::json($response);
}

function setBrightness($moduleId) {
    $input = Flight::request()->data;
    $brightness = $input->brightness ?? rand(0, 100);

    $colors = ['#FFFFFF', '#FF0000', '#00FF00', '#0000FF', '#FFFF00', '#FF00FF', '#00FFFF'];

    $response = [
        'module_id' => $moduleId,
        'color' => $colors[array_rand($colors)],
        'brightness' => $brightness,
        'is_connected' => (bool)rand(0, 1),
        'updated_at' => date('Y-m-d\TH:i:s\Z')
    ];

    Flight::json($response);
}

function setColor($moduleId) {
    $input = Flight::request()->data;
    $color = $input->color ?? '#FFFFFF';

    $response = [
        'module_id' => $moduleId,
        'color' => $color,
        'brightness' => rand(0, 100),
        'is_connected' => (bool)rand(0, 1),
        'updated_at' => date('Y-m-d\TH:i:s\Z')
    ];

    Flight::json($response);
}
?>