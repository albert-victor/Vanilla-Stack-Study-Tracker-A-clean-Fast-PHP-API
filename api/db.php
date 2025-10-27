<?php
// api/db.php

/**
 * DATABASE CONNECTION FILE
 * Hapa tunaanzisha muunganisho wetu kwa database (MySQL) kwa kutumia PDO (PHP Data Objects).
 * PDO inatusaidia kujikinga na SQL Injection kwa kutumia prepared statements.
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'study_tracker_db'); // Badilisha na jina la DB yako
define('DB_USER', 'root');             // Badilisha na username yako
define('DB_PASS', '');                 // Badilisha na password yako

try {
    // Create a new PDO instance
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS
    );

    // Set the PDO error mode to exception for better debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // If connection fails, stop execution and output an error message.
    // In a production environment, you should log this instead of outputting to the user.
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    exit();
}

/**
 * Summary: This file initializes the global $pdo variable for database interactions.
 * It uses PDO to ensure a secure, consistent connection and sets error handling to exceptions.
 */