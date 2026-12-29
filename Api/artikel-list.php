<?php
require_once __DIR__ . '/../class/Database.php';
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
    exit;
}
try {
    $q = is_string($_GET['q'] ?? '') ? trim($_GET['q'] ?? '') : '';
    $page = max(1, (int)filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT));
    $per = (int)filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    if (!in_array($per, [5, 10, 20], true)) $per = 10;
    $urut = ($_GET['sort'] ?? '') === 'lama' ? 'ASC' : 'DESC';
    echo json_encode(['success' => true] + (new Database())->cariArtikel($q, $page, $per, $urut), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
