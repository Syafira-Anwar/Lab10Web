<?php
require_once __DIR__ . '/class/Form.php';
$f = new Form("", "Kirim");
$f->addField("nama", "Nama Lengkap", "text", [], "", true);
$f->addField("pass", "Password", "password", [], "", true);
$f->addField("lahir", "Tanggal Lahir", "date", [], "", true);
$f->addField("jk", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], "", true);
$f->addField("agama", "Agama", "select", array_combine($a = ["Islam","Kristen","Katolik","Hindu","Budha"], $a), "Islam");
$f->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"]);
$f->addField("alamat", "Alamat", "textarea", [], "Jakarta");
echo '<!DOCTYPE html><meta charset="UTF-8"><link rel="stylesheet" href="assets/style.css"><main><h2>Form Input Mahasiswa</h2>';
$f->displayForm();
foreach ($_POST as $k => $v) {
    if ($k === "pass") $v = "(disembunyikan)";
    echo "<p><b>" . htmlspecialchars($k) . ":</b> " . htmlspecialchars(implode(", ", (array)$v)) . "</p>";
}
echo '</main>';
