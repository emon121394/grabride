<?php
/**
 * Dashboard Statistics API
 * GET /api/dashboard/stats.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth();

$pdo = getDBConnection();
$role = getCurrentUserRole();
$userId = getCurrentUserId();

$stats = [];

if ($role === 'admin') {
    // Total users by role
    $stmt = $pdo->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
    $userCounts = [];
    while ($row = $stmt->fetch()) {
        $userCounts[$row['role']] = (int)$row['count'];
    }
    $stats['users'] = $userCounts;

    // Booking stats
    $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM bookings GROUP BY status");
    $bookingCounts = [];
    while ($row = $stmt->fetch()) {
        $bookingCounts[$row['status']] = (int)$row['count'];
    }
    $stats['bookings'] = $bookingCounts;

    // Total revenue
    $stmt = $pdo->query("SELECT SUM(final_fare) as total FROM bookings WHERE status = 'completed'");
    $stats['total_revenue'] = (float)($stmt->fetch()['total'] ?? 0);

    // Recent bookings
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM bookings WHERE DATE(created_at) = CURDATE()");
    $stats['today_bookings'] = (int)$stmt->fetch()['count'];

} elseif ($role === 'customer') {
    $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM bookings WHERE customer_id = ? GROUP BY status");
    $stmt->execute([$userId]);
    $bookingCounts = [];
    while ($row = $stmt->fetch()) {
        $bookingCounts[$row['status']] = (int)$row['count'];
    }
    $stats['bookings'] = $bookingCounts;

    $stmt = $pdo->prepare("SELECT SUM(final_fare) as total FROM bookings WHERE customer_id = ? AND status = 'completed'");
    $stmt->execute([$userId]);
    $stats['total_spent'] = (float)($stmt->fetch()['total'] ?? 0);

} elseif ($role === 'driver') {
    $stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM bookings WHERE driver_id = ? GROUP BY status");
    $stmt->execute([$userId]);
    $bookingCounts = [];
    while ($row = $stmt->fetch()) {
        $bookingCounts[$row['status']] = (int)$row['count'];
    }
    $stats['bookings'] = $bookingCounts;

    $stmt = $pdo->prepare("SELECT SUM(final_fare) as total FROM bookings WHERE driver_id = ? AND status = 'completed'");
    $stmt->execute([$userId]);
    $stats['total_earnings'] = (float)($stmt->fetch()['total'] ?? 0);

    // Average rating
    $stats['avg_rating'] = getDriverRating($userId);

    // Available bookings count
    $vehicle = getDriverVehicle($userId);
    if ($vehicle) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending' AND vehicle_type = ?");
        $stmt->execute([$vehicle['vehicle_type']]);
        $stats['available_bookings'] = (int)$stmt->fetch()['count'];
    } else {
        $stats['available_bookings'] = 0;
    }
}

jsonResponse(['success' => true, 'stats' => $stats]);
