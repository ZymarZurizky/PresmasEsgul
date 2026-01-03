<?php
/**
 * Authentication API - Register
 * POST /api/auth/register.php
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
$validation = validateRequired($input, ['nim', 'nama', 'email', 'password']);
if (!$validation['success']) {
    sendResponse($validation, 400);
}

// Validate password length
if (strlen($input['password']) < PASSWORD_MIN_LENGTH) {
    sendResponse([
        'success' => false,
        'message' => 'Password minimal ' . PASSWORD_MIN_LENGTH . ' karakter'
    ], 400);
}

// Validate email format
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    sendResponse(['success' => false, 'message' => 'Format email tidak valid'], 400);
}

$data = [
    'nim' => sanitizeInput($input['nim']),
    'nama' => sanitizeInput($input['nama']),
    'email' => sanitizeInput($input['email']),
    'password' => $input['password'],
    'fakultas' => isset($input['fakultas']) ? sanitizeInput($input['fakultas']) : null,
    'jurusan' => isset($input['jurusan']) ? sanitizeInput($input['jurusan']) : null,
    'angkatan' => isset($input['angkatan']) ? intval($input['angkatan']) : null
];

$auth = new Auth();
$result = $auth->register($data);

if ($result['success']) {
    sendResponse($result, 201);
} else {
    sendResponse($result, 400);
}

?>
