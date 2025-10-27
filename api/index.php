<?php
// api/index.php

/**
 * MAIN API ROUTER
 * Hii ndio sehemu ya mwanzo ya API yetu. Inapokea maombi yote na kuamua ni faili gani la 'route'
 * litakaloshughulikia ombi hilo kulingana na vigezo vya 'route' na 'method'.
 */

// Enable error reporting for development (remove in production).
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Set appropriate CORS headers for development (allows frontend on a different port/domain to connect).
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight requests (OPTIONS method) sent by the browser.
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include necessary files
require_once 'db.php';
require_once 'functions.php';

// Get the requested route from the URL parameter: index.php?route=...
// Tumetumia 'route' parameter kwa sababu hatutaki kutumia .htaccess.
$route = $_GET['route'] ?? 'default';
$method = $_SERVER['REQUEST_METHOD']; // e.g., 'GET', 'POST', 'PUT', 'DELETE'

// Sanitization: Ensure the route is a simple filename.
$route = preg_replace('/[^a-zA-Z0-9_-]/', '', $route);

// --- ROUTE MAPPING ---

// If no route or an unknown route is provided, return a 404 error.
if (empty($route) || $route === 'default') {
    send_json_response('error', 'Endpoint not found. Check the URL route.', [], 404);
}

// Construct the file path for the specific route handler.
$route_file = __DIR__ . "/routes/{$route}.php";

// 1. Check if the corresponding route file exists.
if (!file_exists($route_file)) {
    send_json_response('error', 'Route handler file not found.', [], 404);
}

// 2. Include the route file. The included file MUST define a function or logic
//    that handles the request based on the $method.
require_once $route_file;

// At this point, the included route file should have executed its logic and sent a response.

// If the script reaches here, it means the route file did not send a response (a logic error).
send_json_response('error', 'Server Error: Route handler failed to provide a response.', [], 500);

/**
 * Summary: This is the central entry point. It handles CORS, includes core files,
 * determines the requested route and HTTP method, and includes the corresponding
 * route file to execute the API logic.
 */