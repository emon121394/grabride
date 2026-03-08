<?php
/**
 * Check Authentication Status API
 * GET /api/auth/check.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

if (isLoggedIn()) {
    $user = getUserById(getCurrentUserId());
    jsonResponse([
        'authenticated' => true,
        'user' => $user
    ]);
} else {
    jsonResponse(['authenticated' => false], 401);
}
