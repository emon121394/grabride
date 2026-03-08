<?php
/**
 * User Registration API
 * POST /api/auth/register.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

// Get input data
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

// Validate required fields
$required = ['first_name', 'last_name', 'email', 'password', 'phone', 'role'];
$missing = validateRequired($required, $data);

if (!empty($missing)) {
    jsonResponse(['error' => 'Missing required fields: ' . implode(', ', $missing)], 400);
}

// Validate email
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Invalid email address'], 400);
}

// Validate password length
if (strlen($data['password']) < 6) {
    jsonResponse(['error' => 'Password must be at least 6 characters'], 400);
}

// Validate role
if (!in_array($data['role'], ['customer', 'driver'])) {
    jsonResponse(['error' => 'Invalid role. Must be customer or driver'], 400);
}

// Sanitize input
$data['first_name'] = sanitize($data['first_name']);
$data['last_name'] = sanitize($data['last_name']);
$data['email'] = sanitize($data['email']);
$data['phone'] = sanitize($data['phone']);

// Register user
$result = registerUser($data);

if ($result['success']) {
    // If registering as driver and vehicle info provided
    if ($data['role'] === 'driver' && isset($data['vehicle_type'])) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO vehicles (driver_id, vehicle_type, brand, model, color, plate_number, year) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $result['user_id'],
            sanitize($data['vehicle_type']),
            sanitize($data['vehicle_brand'] ?? ''),
            sanitize($data['vehicle_model'] ?? ''),
            sanitize($data['vehicle_color'] ?? ''),
            sanitize($data['plate_number'] ?? ''),
            (int)($data['vehicle_year'] ?? date('Y'))
        ]);
    }

    jsonResponse($result, 201);
} else {
    jsonResponse($result, 400);
}
