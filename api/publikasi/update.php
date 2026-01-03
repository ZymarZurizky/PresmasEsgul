<?php
/**
 * Update Publikasi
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
require_once __DIR__ . '/../../models/Publikasi.php';

$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : '';

$auth = new Auth();
$user = $auth->verifyToken($token);

if (!$user) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID publikasi diperlukan']);
    exit();
}

$required = ['judul', 'jenis', 'penerbit', 'tahun_terbit'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Field $field diperlukan"]);
        exit();
    }
}

$publikasi = new Publikasi();
$result = $publikasi->update($data['id'], [
    'judul' => $data['judul'],
    'jenis' => $data['jenis'],
    'penerbit' => $data['penerbit'],
    'tahun_terbit' => $data['tahun_terbit'],
    'kategori' => $data['kategori'] ?? null,
    'indeks' => $data['indeks'] ?? null,
    'abstrak' => $data['abstrak'] ?? null,
    'url' => $data['url'] ?? null,
    'doi' => $data['doi'] ?? null
]);

if ($result['success']) {
    echo json_encode($result);
} else {
    http_response_code(400);
    echo json_encode($result);
}
?>
