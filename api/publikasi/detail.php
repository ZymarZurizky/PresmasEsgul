<?php
/**
 * Publikasi API - Get By ID
 * GET /api/publikasi/detail.php?id=1
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Publikasi.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

if (!isset($_GET['id'])) {
    sendResponse(['success' => false, 'message' => 'ID publikasi tidak ditemukan'], 400);
}

$id = intval($_GET['id']);

$publikasi = new Publikasi();
$result = $publikasi->getById($id);

sendResponse($result, $result['success'] ? 200 : 404);

?>
