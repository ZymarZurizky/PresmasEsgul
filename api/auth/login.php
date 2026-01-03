<?php
/**
 * Authentication API Endpoints
 * POST /api/auth/login.php
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$input = getJsonInput();

// Validate required fields
$validation = validateRequired($input, ['nim', 'password']);
if (!$validation['success']) {
    sendResponse($validation, 400);
}

$nim = sanitizeInput($input['nim']);
$password = $input['password']; // Don't sanitize password

$auth = new Auth();
$result = $auth->login($nim, $password);

if ($result['success']) {
    sendResponse($result, 200);
} else {
    sendResponse($result, 401);
}

?>
