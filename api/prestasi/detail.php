<?php
/**
 * Prestasi API - Get By ID
 * GET /api/prestasi/detail.php?id=1
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Prestasi.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

if (!isset($_GET['id'])) {
    sendResponse(['success' => false, 'message' => 'ID prestasi tidak ditemukan'], 400);
}

$id = intval($_GET['id']);

$prestasi = new Prestasi();
$result = $prestasi->getById($id);

sendResponse($result, $result['success'] ? 200 : 404);

?>
