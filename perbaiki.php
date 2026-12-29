<?php
// Alat perbaikan database untuk localhost. HAPUS setelah dipakai.
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) { http_response_code(403); exit('Hanya localhost'); }
require __DIR__ . '/config.php';
header('Content-Type: text/plain; charset=utf-8');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $c = new mysqli($config['host'], $config['username'], $config['password']);
    echo "Koneksi MySQL: OK\n";
    $db = str_replace('`', '', $config['db_name']);
    $c->query("CREATE DATABASE IF NOT EXISTS `$db`");
    $c->select_db($db);
    $skema = [
        'users' => ['id' => 'INT AUTO_INCREMENT PRIMARY KEY', 'nama' => "VARCHAR(100) NOT NULL DEFAULT ''",
            'email' => "VARCHAR(120) NOT NULL DEFAULT ''", 'password' => "VARCHAR(255) NOT NULL DEFAULT ''",
            'role' => "VARCHAR(10) NOT NULL DEFAULT 'user'"],
        'artikel' => ['id' => 'INT AUTO_INCREMENT PRIMARY KEY', 'judul' => "VARCHAR(150) NOT NULL DEFAULT ''", 'isi' => 'TEXT NULL'],
        'data_barang' => ['id_barang' => 'INT AUTO_INCREMENT PRIMARY KEY', 'kategori' => "VARCHAR(30) NOT NULL DEFAULT ''",
            'nama' => "VARCHAR(100) NOT NULL DEFAULT ''", 'harga_beli' => 'INT NOT NULL DEFAULT 0',
            'harga_jual' => 'INT NOT NULL DEFAULT 0', 'stok' => 'INT NOT NULL DEFAULT 0'],
    ];
    foreach ($skema as $tabel => $kolom) {
        $def = [];
        foreach ($kolom as $k => $t) $def[] = "`$k` $t";
        $c->query("CREATE TABLE IF NOT EXISTS `$tabel` (" . implode(',', $def) . ")");
        $ada = [];
        foreach ($c->query("SHOW COLUMNS FROM `$tabel`") as $r) $ada[strtolower($r['Field'])] = $r;
        foreach ($kolom as $k => $t) {
            if (isset($ada[$k])) continue;
            $c->query("ALTER TABLE `$tabel` ADD `$k` $t");
            echo "Ditambahkan: $tabel.$k\n";
        }
        // kolom lama yang wajib diisi tetapi tidak dipakai aplikasi membuat INSERT gagal
        foreach ($ada as $k => $r) {
            if (!isset($kolom[$k]) && $r['Null'] === 'NO' && $r['Default'] === null && $r['Extra'] === '') {
                $c->query("ALTER TABLE `$tabel` MODIFY `{$r['Field']}` {$r['Type']} NULL");
                echo "Dibuat opsional: $tabel.{$r['Field']}\n";
            }
        }
        echo "Tabel $tabel: OK\n";
    }
    $c->query("DELETE FROM users WHERE password = '' AND email = 'narachan@gmail.com'");
    echo "Selesai. Daftar/login lagi, lalu HAPUS perbaiki.php.\n";
} catch (Throwable $e) {
    echo "GAGAL: " . $e->getMessage() . "\n";
}
