<?php
// api/functions.php

/**
 * HELPER FUNCTIONS FILE
 * Inajumuisha kazi ndogo ndogo za kusaidia mfumo wetu, kama vile kurudisha majibu ya JSON
 * na kuangalia kama token ya mtumiaji ni halali.
 */

/**
 * Standard function to send a JSON response and stop script execution.
 * @param string $status 'success' or 'error'
 * @param string $message A human-readable message.
 * @param array $data Any data payload to send back.
 * @param int $http_code The HTTP status code to send.
 */
function send_json_response(string $status, string $message, array $data = [], int $http_code = 200) {
    // Set the HTTP response code.
    http_response_code($http_code);
    // Set the content type header to application/json.
    header('Content-Type: application/json');

    // Create the final response array.
    $response = [
        'status' => $status,
        'message' => $message
    ];

    // Add data if it exists.
    if (!empty($data)) {
        $response['data'] = $data;
    }

    // Output the JSON encoded response and stop the script.
    echo json_encode($response);
    exit();
}

/**
 * Reads and decodes JSON input from a POST/PUT request body.
 * @return array|null The decoded JSON data as an associative array, or null on failure.
 */
function get_json_input() {
    // file_get_contents('php://input') reads the raw body of the request.
    $json_data = file_get_contents('php://input');
    // Decode the JSON string into a PHP associative array.
    return json_decode($json_data, true);
}


/**
 * Token-based Authentication Check.
 * Hapa tunahakikisha user ame-login kabla ya kuendelea na routes zilizolindwa.
 * Tunatafuta 'Authorization: Bearer <token>' kwenye headers.
 * @global PDO $pdo The database connection object.
 * @return array The authenticated user's data.
 */
function authenticate_user(PDO $pdo): array {
    // Get all HTTP headers sent by the client.
    $headers = getallheaders();

    // 1. Check if Authorization header is present.
    if (!isset($headers['Authorization']) || !preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
        send_json_response('error', 'Authentication required. No token provided.', [], 401);
    }

    // $matches[1] contains the actual token string.
    $token = $matches[1];

    // 2. Look up the token in the database.
    $stmt = $pdo->prepare("SELECT id, name, email, api_token FROM users WHERE api_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    // 3. Check if a user was found with that token.
    if (!$user) {
        // Token is invalid, expired, or doesn't exist.
        send_json_response('error', 'Invalid or expired token. Please log in again.', [], 401);
    }

    // If successful, return the user data.
    return $user;
}

/**
 * Generates a strong, random API token.
 * @return string The generated token.
 */
function generate_api_token(): string {
    // bin2hex(random_bytes(32)) creates a 64-character long hex string.
    return bin2hex(random_bytes(32));
}

/**
 * Summary: This file provides utility functions for standardized JSON API responses,
 * reading JSON input, generating secure tokens, and the crucial `authenticate_user`
 * function to secure our API endpoints.
 */