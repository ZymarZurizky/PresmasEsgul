<?php
header('Content-Type: application/json');
session_start();

// Check authentication - Accept Bearer token dari Authorization header
$token = null;
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $parts = explode(' ', $_SERVER['HTTP_AUTHORIZATION']);
    if (count($parts) === 2 && $parts[0] === 'Bearer') {
        $token = $parts[1];
    }
}

// Fallback ke session jika ada
if (!$token && isset($_SESSION['token'])) {
    $token = $_SESSION['token'];
}

if (!$token) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../config/Database.php';
require_once '../../models/User.php';

try {
    $db = new Database();
    $pdo = $db->connect();
    
    $userModel = new User($pdo);
    $users = $userModel->getAll();
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $users
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to get users',
        'message' => $e->getMessage()
    ]);
}
?>
