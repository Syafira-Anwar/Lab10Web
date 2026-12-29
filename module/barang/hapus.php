<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") $db->delete("data_barang", "id_barang", (int)($_POST["id"] ?? 0));
header("Location: $base/barang/index");
exit;
