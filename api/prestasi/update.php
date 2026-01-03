<?php
/**
 * Update Prestasi
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../models/Prestasi.php';

// Check authentication
$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : '';

$auth = new Auth();
$user = $auth->verifyToken($token);

if (!$user) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get input from POST data (FormData)
if (empty($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID prestasi diperlukan']);
    exit();
}

// Validate required fields
if (empty($_POST['judul']) || empty($_POST['kategori']) || empty($_POST['tingkat']) || 
    empty($_POST['nama_lomba']) || empty($_POST['tanggal_lomba'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Field berikut wajib diisi: judul, kategori, tingkat, nama_lomba, tanggal_lomba']);
    exit();
}

// Handle file upload if provided
$thumbnail = isset($_POST['thumbnail']) ? $_POST['thumbnail'] : null;
if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../../uploads/prestasi/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $fileName = time() . '_' . basename($_FILES['thumbnail']['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetPath)) {
        $thumbnail = 'uploads/prestasi/' . $fileName;
    }
}

$prestasi = new Prestasi();
$updateData = [
    'judul' => $_POST['judul'],
    'kategori' => $_POST['kategori'],
    'tingkat' => $_POST['tingkat'],
    'nama_lomba' => $_POST['nama_lomba'],
    'tanggal_lomba' => $_POST['tanggal_lomba'],
    'deskripsi' => isset($_POST['deskripsi']) ? $_POST['deskripsi'] : ''
];

if ($thumbnail) {
    $updateData['thumbnail'] = $thumbnail;
}

$result = $prestasi->update($_POST['id'], $updateData);

if ($result['success']) {
    echo json_encode($result);
} else {
    http_response_code(400);
    echo json_encode($result);
}
?>
