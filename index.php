<?php
declare(strict_types=1);

// Front entry root agar tetap berjalan baik diakses via Laragon (http://localhost/katalog-order-mvc)
// maupun via `php -S localhost:8080` dari root folder atau `-t public`.
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$publicAsset = __DIR__ . '/public' . $uriPath;

if ($uriPath !== '/' && is_file($publicAsset)) {
    $ext = strtolower(pathinfo($publicAsset, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'css' => 'text/css; charset=UTF-8',
        'js' => 'application/javascript; charset=UTF-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        default => 'application/octet-stream',
    };
    header('Content-Type: ' . $mime);
    readfile($publicAsset);
    exit;
}

require __DIR__ . '/public/index.php';
