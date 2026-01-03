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
    $data = json_decode(file_get_contents('php://input'), true);
    
    $db = new Database();
    $pdo = $db->connect();
    $userModel = new User($pdo);
    
    // Validate required fields
    if (empty($data['username']) || empty($data['password']) || empty($data['role']) || empty($data['nama'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    // Check if username exists
    $existing = $pdo->prepare('SELECT id FROM pengguna WHERE username = ?');
    $existing->execute([$data['username']]);
    if ($existing->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'Username already exists']);
        exit;
    }
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
    
    // Insert user
    $stmt = $pdo->prepare('INSERT INTO pengguna (username, password, nama, role) VALUES (?, ?, ?, ?)');
    $result = $stmt->execute([
        $data['username'],
        $hashedPassword,
        $data['nama'],
        $data['role']
    ]);
    
    if ($result) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'User created successfully',
            'id' => $pdo->lastInsertId()
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create user']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Server error',
        'message' => $e->getMessage()
    ]);
}
?>
