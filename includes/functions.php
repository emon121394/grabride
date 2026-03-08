<?php
/**
 * Helper Functions
 * GrabRide - Ride Booking Application
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Send a JSON response
 *
 * @param array $data Response data
 * @param int $statusCode HTTP status code
 * @return void
 */
function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Sanitize input data
 *
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitize(string $data): string
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate required fields
 *
 * @param array $fields Required field names
 * @param array $data Input data
 * @return array Missing fields
 */
function validateRequired(array $fields, array $data): array
{
    $missing = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || trim($data[$field]) === '') {
            $missing[] = $field;
        }
    }
    return $missing;
}

/**
 * Calculate estimated fare based on distance and vehicle type
 *
 * @param float $distanceKm Distance in kilometers
 * @param string $vehicleType Vehicle type
 * @return float Estimated fare
 */
function calculateFare(float $distanceKm, string $vehicleType): float
{
    $baseFare = [
        'motorcycle' => 40.00,
        'sedan'      => 60.00,
        'suv'        => 80.00,
        'van'        => 100.00,
    ];

    $perKmRate = [
        'motorcycle' => 8.00,
        'sedan'      => 13.00,
        'suv'        => 18.00,
        'van'        => 22.00,
    ];

    $base = $baseFare[$vehicleType] ?? 60.00;
    $rate = $perKmRate[$vehicleType] ?? 13.00;

    return round($base + ($distanceKm * $rate), 2);
}

/**
 * Get user by ID
 *
 * @param int $userId User ID
 * @return array|null User data or null
 */
function getUserById(int $userId): ?array
{
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone, role, is_active, created_at FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/**
 * Get driver's vehicle info
 *
 * @param int $driverId Driver user ID
 * @return array|null Vehicle data or null
 */
function getDriverVehicle(int $driverId): ?array
{
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM vehicles WHERE driver_id = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$driverId]);
    $vehicle = $stmt->fetch();
    return $vehicle ?: null;
}

/**
 * Get driver's average rating
 *
 * @param int $driverId Driver user ID
 * @return float Average rating
 */
function getDriverRating(int $driverId): float
{
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM ratings WHERE rated_user = ?");
    $stmt->execute([$driverId]);
    $result = $stmt->fetch();
    return round((float)($result['avg_rating'] ?? 0), 1);
}

/**
 * Format currency
 *
 * @param float $amount Amount
 * @return string Formatted currency
 */
function formatCurrency(float $amount): string
{
    return '₱' . number_format($amount, 2);
}

/**
 * Format date/time
 *
 * @param string $datetime DateTime string
 * @return string Formatted date/time
 */
function formatDateTime(string $datetime): string
{
    return date('M d, Y h:i A', strtotime($datetime));
}

/**
 * Get booking status badge class
 *
 * @param string $status Booking status
 * @return string Bootstrap badge class
 */
function getStatusBadgeClass(string $status): string
{
    $classes = [
        'pending'     => 'bg-warning text-dark',
        'accepted'    => 'bg-info text-white',
        'in_progress' => 'bg-primary text-white',
        'completed'   => 'bg-success text-white',
        'cancelled'   => 'bg-danger text-white',
    ];
    return $classes[$status] ?? 'bg-secondary';
}
