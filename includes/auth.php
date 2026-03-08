<?php
/**
 * Authentication Helper Functions
 * GrabRide - Ride Booking Application
 */

session_start();

require_once __DIR__ . '/../config/database.php';

/**
 * Register a new user
 *
 * @param array $data User registration data
 * @return array Result with success status and message
 */
function registerUser(array $data): array
{
    $pdo = getDBConnection();

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);

    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email already registered'];
    }

    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (first_name, last_name, email, password, phone, role) VALUES (?, ?, ?, ?, ?, ?)"
    );

    try {
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $hashedPassword,
            $data['phone'],
            $data['role'] ?? 'customer'
        ]);

        return ['success' => true, 'message' => 'Registration successful', 'user_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

/**
 * Authenticate a user
 *
 * @param string $email User email
 * @param string $password User password
 * @return array Result with success status, message, and user data
 */
function loginUser(string $email, string $password): array
{
    $pdo = getDBConnection();

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }

    // Set session data
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['user_role'] = $user['role'];

    return [
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'role' => $user['role']
        ]
    ];
}

/**
 * Check if user is logged in
 *
 * @return bool
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get the currently logged-in user's ID
 *
 * @return int|null
 */
function getCurrentUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get the currently logged-in user's role
 *
 * @return string|null
 */
function getCurrentUserRole(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/**
 * Require authentication - redirect if not logged in
 *
 * @param string|null $requiredRole Required role (optional)
 * @return void
 */
function requireAuth(?string $requiredRole = null): void
{
    if (!isLoggedIn()) {
        if (isApiRequest()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        header('Location: /pages/login.php');
        exit;
    }

    if ($requiredRole !== null && getCurrentUserRole() !== $requiredRole) {
        if (isApiRequest()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        header('Location: /pages/login.php');
        exit;
    }
}

/**
 * Check if the current request is an API request
 *
 * @return bool
 */
function isApiRequest(): bool
{
    return strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false
        || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);
}

/**
 * Logout the current user
 *
 * @return void
 */
function logoutUser(): void
{
    session_unset();
    session_destroy();
}
