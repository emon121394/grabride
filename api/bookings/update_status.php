<?php
/**
 * Update Booking Status API
 * POST /api/bookings/update_status.php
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

if (!isset($data['booking_id']) || !isset($data['status'])) {
    jsonResponse(['error' => 'Booking ID and status are required'], 400);
}

$bookingId = (int)$data['booking_id'];
$newStatus = $data['status'];
$userId = getCurrentUserId();
$role = getCurrentUserRole();

$allowedTransitions = [
    'driver' => [
        'accepted' => 'in_progress',
        'in_progress' => 'completed',
    ],
    'customer' => [
        'pending' => 'cancelled',
    ],
    'admin' => [
        'pending' => 'cancelled',
        'accepted' => 'cancelled',
        'in_progress' => 'completed',
    ],
];

$pdo = getDBConnection();

// Get current booking
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$bookingId]);
$booking = $stmt->fetch();

if (!$booking) {
    jsonResponse(['error' => 'Booking not found'], 404);
}

// Verify permissions
if ($role === 'customer' && $booking['customer_id'] != $userId) {
    jsonResponse(['error' => 'Unauthorized'], 403);
}
if ($role === 'driver' && $booking['driver_id'] != $userId) {
    jsonResponse(['error' => 'Unauthorized'], 403);
}

// Check valid transition
$currentStatus = $booking['status'];
if (!isset($allowedTransitions[$role][$currentStatus]) || $allowedTransitions[$role][$currentStatus] !== $newStatus) {
    jsonResponse(['error' => 'Invalid status transition'], 400);
}

// Build update query
$timestampField = '';
$extraSet = '';
switch ($newStatus) {
    case 'in_progress':
        $extraSet = ', started_at = NOW()';
        break;
    case 'completed':
        $extraSet = ', completed_at = NOW(), final_fare = estimated_fare';
        break;
    case 'cancelled':
        $extraSet = ', cancelled_at = NOW()';
        break;
}

$stmt = $pdo->prepare("UPDATE bookings SET status = ?{$extraSet} WHERE id = ?");
$stmt->execute([$newStatus, $bookingId]);

jsonResponse(['success' => true, 'message' => "Booking status updated to {$newStatus}"]);
