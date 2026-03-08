<?php
/**
 * Accept Booking API (Driver)
 * POST /api/bookings/accept.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth('driver');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

if (!isset($data['booking_id'])) {
    jsonResponse(['error' => 'Booking ID is required'], 400);
}

$pdo = getDBConnection();
$bookingId = (int)$data['booking_id'];
$driverId = getCurrentUserId();

// Check if booking exists and is pending
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND status = 'pending'");
$stmt->execute([$bookingId]);
$booking = $stmt->fetch();

if (!$booking) {
    jsonResponse(['error' => 'Booking not found or already taken'], 404);
}

// Check if driver already has an active booking
$stmt = $pdo->prepare("SELECT id FROM bookings WHERE driver_id = ? AND status IN ('accepted', 'in_progress')");
$stmt->execute([$driverId]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'You already have an active booking. Complete it first.'], 400);
}

// Accept the booking
$stmt = $pdo->prepare("UPDATE bookings SET driver_id = ?, status = 'accepted', accepted_at = NOW() WHERE id = ? AND status = 'pending'");
$stmt->execute([$driverId, $bookingId]);

if ($stmt->rowCount() > 0) {
    jsonResponse(['success' => true, 'message' => 'Booking accepted successfully']);
} else {
    jsonResponse(['error' => 'Booking was already taken by another driver'], 409);
}
