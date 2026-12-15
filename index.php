<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

$routes = [
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"   => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah"  => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"    => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"   => __DIR__ . "/module/kategori/hapus.php",

    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
    "artikel/api-demo"  => __DIR__ . "/module/artikel/api-demo.php",
];

$routeKey = $module . "/" . $page;

$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "kategori/tambah",
    "kategori/ubah",
    "kategori/hapus",
];

if (in_array($routeKey, $protectedRoutes, true)) {
    auth::requireLogin();
}

if ($routeKey === "admin/kelola") {
    auth::requireRole("admin");
}

if (in_array($routeKey, ["artikel/hapus", "kategori/hapus", "auth/logout"], true)) {
    require $routes[$routeKey];
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Rute <code>" . htmlspecialchars($routeKey, ENT_QUOTES, 'UTF-8') . "</code> tidak terdaftar.</p>";
}

include __DIR__ . "/template/footer.php";
?>