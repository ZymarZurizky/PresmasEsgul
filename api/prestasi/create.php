<?php
/**
 * Prestasi API - Create
 * POST /api/prestasi/create.php
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../models/Prestasi.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Verify authentication
$token = getAuthToken();
if (!$token) {
    sendResponse(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
}

$auth = new Auth();
$verifyResult = $auth->verifyToken($token);
if (!$verifyResult['success']) {
    sendResponse($verifyResult, 401);
}

$user = $verifyResult['user'];

// Validate required fields
if (empty($_POST['judul']) || empty($_POST['kategori']) || empty($_POST['tingkat']) || 
    empty($_POST['nama_lomba']) || empty($_POST['tanggal_lomba'])) {
    sendResponse(['success' => false, 'message' => 'Field berikut wajib diisi: judul, kategori, tingkat, nama_lomba, tanggal_lomba'], 400);
}

// Handle file upload
$thumbnail = null;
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

// Prepare data
$data = [
    'user_id' => $user['id'],
    'judul' => sanitizeInput($_POST['judul']),
    'deskripsi' => isset($_POST['deskripsi']) ? sanitizeInput($_POST['deskripsi']) : null,
    'kategori' => sanitizeInput($_POST['kategori']),
    'tingkat' => sanitizeInput($_POST['tingkat']),
    'nama_lomba' => sanitizeInput($_POST['nama_lomba']),
    'tanggal_lomba' => sanitizeInput($_POST['tanggal_lomba']),
    'thumbnail' => $thumbnail,
    'status' => 'pending'
];

$prestasi = new Prestasi();
$result = $prestasi->create($data);

sendResponse($result, $result['success'] ? 201 : 400);

?>
