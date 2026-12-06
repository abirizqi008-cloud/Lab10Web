<?php

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

session_start();

// Membuat objek database
$db = new Database();

// Membaca alamat URL
$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

// Daftar halaman yang diizinkan
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php"
];

$routeKey = $module . "/" . $page;

// Proses hapus sebelum header ditampilkan
if ($routeKey === "artikel/hapus") {
    require $routes[$routeKey];
    exit;
}

// Memanggil template header
include __DIR__ . "/template/header.php";

// Menentukan halaman
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Memanggil template footer
include __DIR__ . "/template/footer.php";

?>