<?php
/**
 * Publikasi API - Get All
 * GET /api/publikasi/index.php
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../models/Publikasi.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

// Get query parameters
$filters = [
    'jenis' => $_GET['jenis'] ?? null,
    'tahun' => $_GET['tahun'] ?? null,
    'kategori' => $_GET['kategori'] ?? null,
    'search' => $_GET['search'] ?? null,
    'user_id' => $_GET['user_id'] ?? null
];

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = isset($_GET['per_page']) ? max(1, min(100, intval($_GET['per_page']))) : 12;

$publikasi = new Publikasi();
$result = $publikasi->getAll($filters, $page, $perPage);

sendResponse($result, $result['success'] ? 200 : 500);

?>
