<?php
/**
 * Rate a Booking API
 * POST /api/bookings/rate.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth();

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$required = ['booking_id', 'rating'];
$missing = validateRequired($required, $data);

if (!empty($missing)) {
    jsonResponse(['error' => 'Missing required fields: ' . implode(', ', $missing)], 400);
}

$bookingId = (int)$data['booking_id'];
$rating = (int)$data['rating'];
$comment = isset($data['comment']) ? sanitize($data['comment']) : null;

if ($rating < 1 || $rating > 5) {
    jsonResponse(['error' => 'Rating must be between 1 and 5'], 400);
}

$pdo = getDBConnection();
$userId = getCurrentUserId();
$role = getCurrentUserRole();

// Get booking
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND status = 'completed'");
$stmt->execute([$bookingId]);
$booking = $stmt->fetch();

if (!$booking) {
    jsonResponse(['error' => 'Booking not found or not completed'], 404);
}

// Determine who is being rated
if ($role === 'customer' && $booking['customer_id'] == $userId) {
    $ratedUser = $booking['driver_id'];
} elseif ($role === 'driver' && $booking['driver_id'] == $userId) {
    $ratedUser = $booking['customer_id'];
} else {
    jsonResponse(['error' => 'Unauthorized'], 403);
}

// Check if already rated
$stmt = $pdo->prepare("SELECT id FROM ratings WHERE booking_id = ? AND rated_by = ?");
$stmt->execute([$bookingId, $userId]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'You have already rated this booking'], 400);
}

// Insert rating
$stmt = $pdo->prepare("INSERT INTO ratings (booking_id, rated_by, rated_user, rating, comment) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$bookingId, $userId, $ratedUser, $rating, $comment]);

jsonResponse(['success' => true, 'message' => 'Rating submitted successfully']);
