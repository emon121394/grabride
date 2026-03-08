<?php
/**
 * List Bookings API
 * GET /api/bookings/list.php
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
$status = $_GET['status'] ?? null;

$params = [];
$where = [];

if ($role === 'customer') {
    $where[] = "b.customer_id = ?";
    $params[] = $userId;
} elseif ($role === 'driver') {
    // Drivers see pending bookings (available) or their own accepted/in_progress bookings
    if ($status === 'pending') {
        $where[] = "b.status = 'pending'";
        // Only show bookings matching driver's vehicle type
        $vehicle = getDriverVehicle($userId);
        if ($vehicle) {
            $where[] = "b.vehicle_type = ?";
            $params[] = $vehicle['vehicle_type'];
        }
    } else {
        $where[] = "b.driver_id = ?";
        $params[] = $userId;
    }
}

if ($status && $status !== 'all') {
    if ($role !== 'driver' || $status !== 'pending') {
        $where[] = "b.status = ?";
        $params[] = $status;
    }
}

$whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT b.*,
        CONCAT(c.first_name, ' ', c.last_name) as customer_name,
        c.phone as customer_phone,
        CONCAT(COALESCE(d.first_name, ''), ' ', COALESCE(d.last_name, '')) as driver_name,
        d.phone as driver_phone
        FROM bookings b
        LEFT JOIN users c ON b.customer_id = c.id
        LEFT JOIN users d ON b.driver_id = d.id
        {$whereClause}
        ORDER BY b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

jsonResponse(['success' => true, 'bookings' => $bookings]);
