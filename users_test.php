<?php
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
    echo "Koneksi berhasil.<br>";
    $email = "uji" . time() . "@contoh.com";
    $db->insert("users", ["nama" => "O'Brien <uji>", "email" => $email]);
    echo "Insert berhasil.<br>";
    foreach ($db->getAll("users") as $u) {
        echo htmlspecialchars($u["nama"] . " - " . $u["email"]) . "<br>";
        if ($u["email"] === $email) $id = $u["id"];
    }
    $db->delete("users", "id", $id);
    echo "Delete data uji berhasil.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Operasi database gagal.";
}
