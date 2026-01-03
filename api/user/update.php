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

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'User ID required']);
        exit;
    }
    
    $db = new Database();
    $pdo = $db->connect();
    
    // Build update query
    $updates = [];
    $params = [];
    
    if (!empty($data['nama'])) {
        $updates[] = 'nama = ?';
        $params[] = $data['nama'];
    }
    
    if (!empty($data['role'])) {
        $updates[] = 'role = ?';
        $params[] = $data['role'];
    }
    
    if (!empty($data['password'])) {
        $updates[] = 'password = ?';
        $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
    }
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['error' => 'No fields to update']);
        exit;
    }
    
    $params[] = $data['id'];
    $query = 'UPDATE pengguna SET ' . implode(', ', $updates) . ' WHERE id = ?';
    
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute($params);
    
    if ($result) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'User updated successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update user']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Server error',
        'message' => $e->getMessage()
    ]);
}
?>
