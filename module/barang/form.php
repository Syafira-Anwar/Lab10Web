<?php
$ubah = $path === "barang/ubah";
$id = (int)($_GET["id"] ?? 0);
$data = $ubah ? $db->get("data_barang", "id_barang", $id)
    : ["nama" => "", "kategori" => "Elektronik", "harga_beli" => "", "harga_jual" => "", "stok" => ""];
if (!$data) { http_response_code(404); echo "<h2>Barang tidak ditemukan</h2>"; return; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach (["nama", "kategori", "harga_beli", "harga_jual", "stok"] as $k) $data[$k] = trim($_POST[$k] ?? "");
    $angka = array_filter([$data["harga_beli"], $data["harga_jual"], $data["stok"]], fn($v) => ctype_digit($v));
    if ($data["nama"] === "" || count($angka) < 3) {
        $error = "Nama wajib diisi; harga dan stok harus angka bulat.";
    } else {
        $row = array_intersect_key($data, array_flip(["nama", "kategori", "harga_beli", "harga_jual", "stok"]));
        $ubah ? $db->update("data_barang", $row, "id_barang", $id) : $db->insert("data_barang", $row);
        header("Location: $base/barang/index");
        exit;
    }
}
$kat = ["Elektronik", "Komputer", "Hand Phone"];
$form = new Form("", $ubah ? "Simpan perubahan" : "Tambah barang");
$form->addField("nama", "Nama Barang", "text", [], $data["nama"], true);
$form->addField("kategori", "Kategori", "select", array_combine($kat, $kat), $data["kategori"]);
$form->addField("harga_beli", "Harga Beli", "number", [], $data["harga_beli"], true);
$form->addField("harga_jual", "Harga Jual", "number", [], $data["harga_jual"], true);
$form->addField("stok", "Stok", "number", [], $data["stok"], true);
echo "<h2>" . ($ubah ? "Ubah" : "Tambah") . " Barang</h2><p class=\"error\">" . e($error) . "</p>";
$form->displayForm(["token" => $_SESSION["token"]]);
