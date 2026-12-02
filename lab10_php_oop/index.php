<?php
ob_start();
session_start();
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// ---- Helper ----
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function flash($msg, $type = "ok") { $_SESSION["flash"] = ["msg" => $msg, "type" => $type]; }
function redirect($path) { header("Location: " . BASE_URL . $path); exit; }

// ---- Routing ----
$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// Whitelist route
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php",
];
$routeKey = $module . "/" . $page;

try {
    $db = new Database();
} catch (RuntimeException $ex) {
    $db = null;
    $dbError = $ex->getMessage();
}

if (isset($routes[$routeKey])) {
    if ($db) {
        try {
            require $routes[$routeKey];
        } catch (RuntimeException $ex) {
            echo '<div class="alert fail">' . e($ex->getMessage()) . '</div>';
        }
    }
} else {
    http_response_code(404);
}

$konten = ob_get_clean();   // jika redirect sudah terjadi, bagian ini tidak tercapai

include __DIR__ . "/template/header.php";
if (!$db) {
    echo '<div class="alert fail">' . e($dbError) . ' Periksa config.php dan service MySQL.</div>';
} elseif (!isset($routes[$routeKey])) {
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . '/artikel/index">Kembali ke beranda</a></p>';
} else {
    echo $konten;
}
include __DIR__ . "/template/footer.php";
?>
