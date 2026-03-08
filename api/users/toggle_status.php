<?php
/**
 * Toggle User Active Status API (Admin)
 * POST /api/users/toggle_status.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth('admin');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

if (!isset($data['user_id'])) {
    jsonResponse(['error' => 'User ID is required'], 400);
}

$userId = (int)$data['user_id'];

// Prevent admin from deactivating themselves
if ($userId === getCurrentUserId()) {
    jsonResponse(['error' => 'You cannot deactivate your own account'], 400);
}

$pdo = getDBConnection();
$stmt = $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
$stmt->execute([$userId]);

if ($stmt->rowCount() > 0) {
    jsonResponse(['success' => true, 'message' => 'User status updated']);
} else {
    jsonResponse(['error' => 'User not found'], 404);
}
