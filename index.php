<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
Auth::start();
$base = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
$path = trim($_SERVER["PATH_INFO"] ?? "", "/") ?: "barang/index";
$routes = [
    "artikel/index" => "module/artikel/index.php",
    "auth/login"    => "module/auth/login.php",
    "auth/register" => "module/auth/login.php",
    "auth/logout"   => "module/auth/logout.php",
    "artikel/api-demo" => "module/artikel/api-demo.php",
    "barang/index"  => "module/barang/index.php",
    "barang/tambah" => "module/barang/form.php",
    "barang/ubah"   => "module/barang/form.php",
    "barang/hapus"  => "module/barang/hapus.php",
];
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
header("Cache-Control: no-store"); // halaman terlindungi tidak disimpan browser setelah logout
ob_start();
try {
    if (!isset($routes[$path])) {
        http_response_code(404);
        echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    } elseif ($_SERVER["REQUEST_METHOD"] === "POST" && !hash_equals($_SESSION["token"], $_POST["token"] ?? "")) {
        http_response_code(403);
        echo "<p>Sesi tidak valid. Muat ulang halaman.</p>";
    } elseif (str_starts_with($path, "barang/") && !Auth::user()) {
        header("Location: $base/auth/login");
        exit;
    } else {
        $db = new Database();
        require __DIR__ . "/" . $routes[$path];
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    echo "<p>Terjadi kesalahan. Periksa MySQL dan config.php.</p>";
    if (in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1", "::1"], true)) echo "<p class=\"error\">Detail (localhost): " . e($ex->getMessage()) . "</p>";
}
$content = ob_get_clean();
require __DIR__ . "/template/header.php";
echo $content;
require __DIR__ . "/template/footer.php";
