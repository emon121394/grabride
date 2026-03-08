<?php
/**
 * List Users API (Admin)
 * GET /api/users/list.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

requireAuth('admin');

$pdo = getDBConnection();
$role = $_GET['role'] ?? null;

$sql = "SELECT u.id, u.first_name, u.last_name, u.email, u.phone, u.role, u.is_active, u.created_at,
        (SELECT COUNT(*) FROM bookings b WHERE b.customer_id = u.id OR b.driver_id = u.id) as total_bookings,
        (SELECT AVG(r.rating) FROM ratings r WHERE r.rated_user = u.id) as avg_rating
        FROM users u";

$params = [];
if ($role) {
    $sql .= " WHERE u.role = ?";
    $params[] = $role;
}

$sql .= " ORDER BY u.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

jsonResponse(['success' => true, 'users' => $users]);
