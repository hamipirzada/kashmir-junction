<?php
// Router for PHP development server
// This file handles routing when using php -S

$requestUri = $_SERVER['REQUEST_URI'];
$requestPath = parse_url($requestUri, PHP_URL_PATH);

// If the request is for a static file that exists, serve it directly
if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$/', $requestPath)) {
    $filePath = __DIR__ . $requestPath;
    if (file_exists($filePath)) {
        return false; // Serve the file directly
    }
}

// For all other requests, route through index.php
require_once __DIR__ . '/index.php';
?>