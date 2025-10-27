<?php
// api/routes/topics.php

/**
 * STUDY TOPICS CRUD ROUTE HANDLER
 * Inashughulikia: /?route=topics
 * Functions: CRUD (GET, POST, PUT, DELETE).
 * ALL endpoints in this file require valid authentication.
 */

// 1. AUTHENTICATION FIRST: All operations require a valid token.
// authenticate_user() will stop the script and send a 401 error if the token is invalid.
// $authenticated_user will contain the user's data (id, name, email).
$authenticated_user = authenticate_user($pdo);
$user_id = $authenticated_user['id'];

// Get the optional topic ID from the URL (e.g., /?route=topics&id=123)
$topic_id = $_GET['id'] ?? null;
$input = get_json_input(); // Get the request body for POST/PUT

switch ($method) {
    case 'GET':
        if ($topic_id) {
            // --- READ ONE TOPIC ---
            // Tunatafuta topic moja tu kwa kutumia ID na kuhakikisha ni ya user huyu.
            $stmt = $pdo->prepare("SELECT id, title, description, status, created_at FROM topics WHERE id = ? AND user_id = ?");
            $stmt->execute([$topic_id, $user_id]);
            $topic = $stmt->fetch();

            if ($topic) {
                send_json_response('success', 'Topic retrieved successfully.', ['topic' => $topic]);
            } else {
                send_json_response('error', 'Topic not found or you do not have permission to view it.', [], 404);
            }
        } else {
            // --- READ ALL TOPICS ---
            // Tunarudisha topics zote za user aliye-login.
            $stmt = $pdo->prepare("SELECT id, title, description, status, created_at FROM topics WHERE user_id = ? ORDER BY id DESC");
            $stmt->execute([$user_id]);
            $topics = $stmt->fetchAll();

            send_json_response('success', 'All study topics retrieved.', ['topics' => $topics]);
        }
        break;

    case 'POST':
        // --- CREATE NEW TOPIC ---
        // Tunahakikisha title ipo kisha tunai-save kwenye DB na kumpa user ID mpya.
        $title = $input['title'] ?? '';
        $description = $input['description'] ?? '';
        $status = $input['status'] ?? 'To Do';

        if (empty($title)) {
            send_json_response('error', 'Topic title is required.', [], 400);
        }

        $stmt = $pdo->prepare("INSERT INTO topics (user_id, title, description, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $description, $status]);

        send_json_response('success', 'New study topic created.', [
            'id' => $pdo->lastInsertId(),
            'title' => $title
        ], 201);
        break;

    case 'PUT':
        // --- UPDATE TOPIC ---
        // Tunabadilisha taarifa za topic iliyopo. Ni lazima topic_id iwepo kwenye URL.
        if (!$topic_id) {
            send_json_response('error', 'Topic ID is required to update a topic.', [], 400);
        }

        // Only allow updating title, description, and status.
        $title = $input['title'] ?? null;
        $description = $input['description'] ?? null;
        $status = $input['status'] ?? null;

        // Build the update query dynamically.
        $set_parts = [];
        $params = [];
        if ($title !== null) { $set_parts[] = 'title = ?'; $params[] = $title; }
        if ($description !== null) { $set_parts[] = 'description = ?'; $params[] = $description; }
        if ($status !== null) { $set_parts[] = 'status = ?'; $params[] = $status; }

        if (empty($set_parts)) {
            send_json_response('error', 'No valid fields provided for update.', [], 400);
        }

        // Add topic_id and user_id to the params array for the WHERE clause.
        $params[] = $topic_id;
        $params[] = $user_id;

        $sql = "UPDATE topics SET " . implode(', ', $set_parts) . " WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        if ($stmt->rowCount() > 0) {
            send_json_response('success', 'Study topic updated successfully.');
        } else {
            send_json_response('error', 'Topic not found or no changes were made.', [], 404);
        }
        break;

    case 'DELETE':
        // --- DELETE TOPIC ---
        // Tunafuta topic kwa kutumia ID na kuhakikisha ni ya user aliye-login.
        if (!$topic_id) {
            send_json_response('error', 'Topic ID is required to delete a topic.', [], 400);
        }

        $stmt = $pdo->prepare("DELETE FROM topics WHERE id = ? AND user_id = ?");
        $stmt->execute([$topic_id, $user_id]);

        if ($stmt->rowCount() > 0) {
            send_json_response('success', 'Study topic deleted successfully.');
        } else {
            send_json_response('error', 'Topic not found or you do not have permission to delete it.', [], 404);
        }
        break;

    default:
        send_json_response('error', 'Method not allowed.', [], 405);
        break;
}

/**
 * Summary: This route file manages the Study Topic resource. It is fully protected by
 * the `authenticate_user` function. It implements GET (all/one), POST, PUT, and DELETE
 * operations using clean PDO prepared statements.
 */