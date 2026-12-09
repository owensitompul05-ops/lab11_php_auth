<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $reqPath = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH) ?: "/";
    $basePath = Auth::basePath();
    if ($basePath !== "" && strpos($reqPath, $basePath) === 0) {
        $reqPath = substr($reqPath, strlen($basePath));
    }
    $path = ($reqPath === "/" || $reqPath === "" || $reqPath === "/index.php") ? "/barang/index" : $reqPath;
}

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php",
];

$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
];

$adminRoutes = [
    "admin/kelola",
];

if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

$activeRoute = $routeKey;
$pageTitle = "Aplikasi OOP & Auth Modular";

ob_start();
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="card not-found">';
    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';
    echo '<p>Route <code>' . Auth::e($routeKey) . '</code> tidak terdaftar pada whitelist router.</p>';
    echo '<a href="' . Auth::e(Auth::url("barang/index")) . '" class="btn btn-primary">Kembali ke Daftar Barang</a>';
    echo '</div>';
}
$pageContent = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $pageContent;
include __DIR__ . "/template/footer.php";
