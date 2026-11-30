<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

$basePath   = "/lab10_php_oop";
$requestUri = parse_url($_SERVER["REQUEST_URI"] ?? "", PHP_URL_PATH);
$path       = $_SERVER["PATH_INFO"] ?? str_replace($basePath, "", $requestUri);

if ($path === "" || $path === "/" || $path === "/index.php") {
    $path = "/artikel/index";
}

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";