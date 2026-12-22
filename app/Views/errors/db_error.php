<?php
declare(strict_types=1);
/** @var string $errorMessage */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koneksi Database Gagal | NiagaDesk</title>
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
</head>
<body class="error-body">
    <main class="error-shell">
        <section class="panel error-panel" role="alert">
            <p class="error-code">Koneksi MySQL Terputus</p>
            <h1>Database belum siap diakses</h1>
            <p class="error-desc">
                Aplikasi gagal terhubung ke MySQL melalui <code>config/database.php</code>. Pastikan server MySQL di Laragon sudah dijalankan dan file <code>database/schema.sql</code> sudah diimpor.
            </p>
            <div class="error-detail-box">
                <strong>Pesan teknis:</strong>
                <span><?= e($errorMessage) ?></span>
            </div>
            <div class="error-steps">
                <h2>Langkah perbaikan cepat:</h2>
                <ol>
                    <li>Buka Laragon lalu klik <strong>Start All</strong> (atau jalankan service MySQL di port 3306).</li>
                    <li>Impor file <code>database/schema.sql</code> lewat HeidiSQL atau phpMyAdmin agar database <code>katalog_order_db</code> terbentuk.</li>
                    <li>Sesuaikan host, user, atau password di <code>config/database.php</code> jika konfigurasi lokal berbeda.</li>
                </ol>
            </div>
            <div class="error-actions">
                <a class="btn btn-primary" href="<?= e(route_url('dashboard', 'index')) ?>">Coba Muat Ulang</a>
            </div>
        </section>
    </main>
</body>
</html>
