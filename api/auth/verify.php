<?php
/**
 * Authentication API - Verify Token
 * GET /api/auth/verify.php
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

$token = getAuthToken();

if (!$token) {
    sendResponse(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
}

$auth = new Auth();
$result = $auth->verifyToken($token);

sendResponse($result, $result['success'] ? 200 : 401);

?>
