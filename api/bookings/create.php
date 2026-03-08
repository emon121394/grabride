<?php
/**
 * Create Booking API
 * POST /api/bookings/create.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth('customer');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    $data = $_POST;
}

$required = ['pickup_location', 'dropoff_location', 'vehicle_type'];
$missing = validateRequired($required, $data);

if (!empty($missing)) {
    jsonResponse(['error' => 'Missing required fields: ' . implode(', ', $missing)], 400);
}

$vehicleTypes = ['motorcycle', 'sedan', 'suv', 'van'];
if (!in_array($data['vehicle_type'], $vehicleTypes)) {
    jsonResponse(['error' => 'Invalid vehicle type'], 400);
}

$distanceKm = (float)($data['distance_km'] ?? rand(2, 30));
$estimatedFare = calculateFare($distanceKm, $data['vehicle_type']);

$pdo = getDBConnection();
$stmt = $pdo->prepare(
    "INSERT INTO bookings (customer_id, vehicle_type, pickup_location, pickup_lat, pickup_lng, dropoff_location, dropoff_lat, dropoff_lng, distance_km, estimated_fare, notes, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
);

try {
    $stmt->execute([
        getCurrentUserId(),
        $data['vehicle_type'],
        sanitize($data['pickup_location']),
        $data['pickup_lat'] ?? null,
        $data['pickup_lng'] ?? null,
        sanitize($data['dropoff_location']),
        $data['dropoff_lat'] ?? null,
        $data['dropoff_lng'] ?? null,
        $distanceKm,
        $estimatedFare,
        isset($data['notes']) ? sanitize($data['notes']) : null
    ]);

    $bookingId = $pdo->lastInsertId();

    jsonResponse([
        'success' => true,
        'message' => 'Booking created successfully',
        'booking' => [
            'id' => $bookingId,
            'estimated_fare' => $estimatedFare,
            'distance_km' => $distanceKm,
            'status' => 'pending'
        ]
    ], 201);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Failed to create booking: ' . $e->getMessage()], 500);
}
