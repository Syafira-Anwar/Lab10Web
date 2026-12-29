<?php
require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
ini_set('display_errors', '0');
Auth::start();
header('Content-Type: application/json; charset=utf-8');

function kirim($status, $body) {
    http_response_code($status);
    echo json_encode(['success' => $status < 400] + $body, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    kirim(405, ['message' => 'Method tidak diizinkan']);
}
if ($method !== 'GET') {
    if (!Auth::user()) kirim(401, ['message' => 'Silakan login terlebih dahulu']);
    if (!hash_equals($_SESSION['token'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) kirim(403, ['message' => 'Token CSRF tidak valid']);
    if ($method === 'DELETE' && Auth::user()['role'] !== 'admin') kirim(403, ['message' => 'Hanya admin yang dapat menghapus']);
}
try {
    $db = new Database();
    if ($method === 'GET') kirim(200, ['data' => array_reverse($db->getAll('artikel'))]);

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($method !== 'POST') {
        if (!$id || $id < 1) kirim(400, ['message' => 'ID tidak valid']);
        if (!$db->get('artikel', 'id', $id)) kirim(404, ['message' => 'Artikel tidak ditemukan']);
    }
    if ($method === 'DELETE') {
        $db->delete('artikel', 'id', $id);
        kirim(200, ['message' => 'Artikel berhasil dihapus']);
    }
    $input = json_decode(file_get_contents('php://input'), true);
    $data = [];
    foreach (['judul', 'isi'] as $k) {
        $data[$k] = is_string($input[$k] ?? null) ? trim($input[$k]) : '';
        if ($data[$k] === '') kirim(400, ['message' => 'Judul dan isi wajib diisi']);
    }
    if (strlen($data['judul']) > 150) kirim(400, ['message' => 'Judul maksimal 150 karakter']);
    if ($method === 'PUT') {
        $db->update('artikel', $data, 'id', $id);
        kirim(200, ['message' => 'Artikel berhasil diperbarui']);
    }
    $db->insert('artikel', $data);
    kirim(201, ['message' => 'Artikel berhasil ditambahkan', 'id' => $db->lastId()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['message' => 'Terjadi kesalahan pada server']);
}
