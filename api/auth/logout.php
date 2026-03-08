<?php
/**
 * User Logout API
 * POST /api/auth/logout.php
 */

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

logoutUser();

jsonResponse(['success' => true, 'message' => 'Logged out successfully']);
