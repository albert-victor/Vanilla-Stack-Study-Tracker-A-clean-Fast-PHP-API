<?php
// api/routes/user.php

/**
 * USER AUTHENTICATION ROUTE HANDLER
 * Inashughulikia: /?route=user
 * Functions: Register (POST) and Login (POST).
 * Note: $pdo and send_json_response() are available from index.php/functions.php.
 */

// Ensure this file is only included by the main index.php
if (!defined('DB_HOST')) {
    // In a real project, you would define a constant in index.php and check for it here.
    // For this example, we rely on the included files' context.
}

// Get the data from the request body (for POST/PUT requests).
$input = get_json_input();

switch ($method) {
    case 'POST':
        // Check for specific action type in the route parameter (e.g., /?route=user&action=login)
        $action = $_GET['action'] ?? '';

        if ($action === 'register') {
            // --- USER REGISTRATION ---
            // Hapa tunam-register user mpya. Tunahakikisha data ipo na tuna-hash password.

            $name = $input['name'] ?? '';
            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                send_json_response('error', 'Name, email, and password are required for registration.', [], 400);
            }

            // 1. Hash the password securely.
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                // 2. Prepare and execute the SQL statement to insert the user.
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashed_password]);

                send_json_response('success', 'User registered successfully! You can now log in.', [
                    'user_id' => $pdo->lastInsertId(),
                    'email' => $email
                ], 201); // 201 Created

            } catch (PDOException $e) {
                // Check for duplicate entry error code (often 23000 for MySQL)
                if ($e->getCode() == '23000') {
                    send_json_response('error', 'Email address is already in use.', [], 409); // 409 Conflict
                }
                // Handle other database errors.
                send_json_response('error', 'Database error during registration.', [], 500);
            }

        } elseif ($action === 'login') {
            // --- USER LOGIN ---
            // Tunatafuta user kwa email kisha tuna-verify password.

            $email = $input['email'] ?? '';
            $password = $input['password'] ?? '';

            if (empty($email) || empty($password)) {
                send_json_response('error', 'Email and password are required for login.', [], 400);
            }

            // 1. Fetch the user by email.
            $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($password, $user['password'])) {
                // If user not found OR password check fails.
                send_json_response('error', 'Invalid email or password.', [], 401);
            }

            // 2. Password is correct. Generate a new API token.
            $new_token = generate_api_token();

            // 3. Save the new token to the database.
            $stmt_update = $pdo->prepare("UPDATE users SET api_token = ? WHERE id = ?");
            $stmt_update->execute([$new_token, $user['id']]);

            // 4. Return the new token and user info to the client.
            send_json_response('success', 'Login successful! Welcome back.', [
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'token' => $new_token // This is the key for subsequent requests.
            ]);

        } elseif ($action === 'logout') {
            // --- USER LOGOUT ---
            // Tunahakikisha token ni halali, kisha tunaifuta kwenye DB.

            // 1. Authenticate the user (gets user data based on the token).
            $user = authenticate_user($pdo);

            // 2. Clear the token in the database.
            $stmt_clear = $pdo->prepare("UPDATE users SET api_token = NULL WHERE id = ?");
            $stmt_clear->execute([$user['id']]);

            send_json_response('success', 'You have been successfully logged out. Token cleared.');

        } else {
            // Unknown action for POST method on /user route.
            send_json_response('error', 'Invalid action for user resource.', [], 400);
        }
        break;

    default:
        send_json_response('error', 'Method not allowed for user resource.', [], 405);
        break;
}

/**
 * Summary: This file handles all user authentication logic: register, login (which generates a token),
 * and logout (which clears the token). It uses prepared statements and password hashing for security.
 */