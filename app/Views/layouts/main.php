<?php
declare(strict_types=1);

$activePage = current_page();
$flash = get_flash();
$docTitle = isset($pageTitle) ? $pageTitle . ' | NiagaDesk' : 'NiagaDesk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($docTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
</head>
<body>
    <a class="skip-link" href="#main-content">Langsung ke konten utama</a>

    <div class="app-shell" id="appShell">
        <header class="mobile-topbar">
            <button
                type="button"
                class="mobile-menu-btn"
                id="mobileMenuTrigger"
                aria-expanded="false"
                aria-controls="sidebarNav"
                aria-label="Buka menu navigasi"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                </svg>
                <span>Menu</span>
            </button>
            <a class="brand-wordmark" href="<?= e(route_url('dashboard', 'index')) ?>">NiagaDesk</a>
            <a class="btn btn-primary btn-compact" href="<?= e(route_url('orders', 'create')) ?>">+ Order</a>
        </header>

        <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

        <aside class="sidebar" id="sidebarNav" aria-label="Navigasi utama">
            <div class="sidebar-header">
                <a class="brand-block" href="<?= e(route_url('dashboard', 'index')) ?>">
                    <span class="brand-mark" aria-hidden="true">ND</span>
                    <span class="brand-text">
                        <span class="brand-name">NiagaDesk</span>
                        <span class="brand-sub">Katalog &amp; Order</span>
                    </span>
                </a>
                <button
                    type="button"
                    class="sidebar-collapse-btn"
                    id="sidebarCollapseBtn"
                    aria-expanded="true"
                    aria-label="Ciutkan bilah samping"
                    title="Ciutkan bilah samping"
                >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M15 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>

            <nav class="sidebar-nav" aria-label="Menu aplikasi">
                <div class="nav-group">
                    <p class="nav-group-label">Ringkasan</p>
                    <a
                        href="<?= e(route_url('dashboard', 'index')) ?>"
                        class="nav-link <?= $activePage === 'dashboard' ? 'is-active' : '' ?>"
                        <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>
                        aria-label="Dashboard"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <rect x="3" y="3" width="8" height="9" rx="1.5" />
                            <rect x="13" y="3" width="8" height="5" rx="1.5" />
                            <rect x="13" y="10" width="8" height="11" rx="1.5" />
                            <rect x="3" y="14" width="8" height="7" rx="1.5" />
                        </svg>
                        <span class="nav-label">Dashboard</span>
                    </a>
                </div>

                <div class="nav-group">
                    <p class="nav-group-label">Master Data</p>
                    <a
                        href="<?= e(route_url('products', 'index')) ?>"
                        class="nav-link <?= $activePage === 'products' ? 'is-active' : '' ?>"
                        <?= $activePage === 'products' ? 'aria-current="page"' : '' ?>
                        aria-label="Produk"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path d="M21 8l-9-5-9 5v8l9 5 9-5V8z" stroke-linejoin="round" />
                            <path d="M3 8l9 5 9-5M12 13v9" stroke-linejoin="round" />
                        </svg>
                        <span class="nav-label">Produk</span>
                    </a>
                    <a
                        href="<?= e(route_url('customers', 'index')) ?>"
                        class="nav-link <?= $activePage === 'customers' ? 'is-active' : '' ?>"
                        <?= $activePage === 'customers' ? 'aria-current="page"' : '' ?>
                        aria-label="Pelanggan"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <circle cx="9" cy="8" r="3.5" />
                            <path d="M2.5 19.5c.8-3 3.4-4.5 6.5-4.5s5.7 1.5 6.5 4.5" stroke-linecap="round" />
                            <path d="M16.5 11a2.5 2.5 0 100-5M18 15.5c1.8.4 3 1.7 3.5 4" stroke-linecap="round" />
                        </svg>
                        <span class="nav-label">Pelanggan</span>
                    </a>
                </div>

                <div class="nav-group">
                    <p class="nav-group-label">Transaksi</p>
                    <a
                        href="<?= e(route_url('orders', 'index')) ?>"
                        class="nav-link <?= $activePage === 'orders' ? 'is-active' : '' ?>"
                        <?= $activePage === 'orders' ? 'aria-current="page"' : '' ?>
                        aria-label="Order"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path d="M6 3h12l2 4v13a1 1 0 01-1 1H5a1 1 0 01-1-1V7l2-4z" stroke-linejoin="round" />
                            <path d="M4 7h16M9 11h6M9 15h4" stroke-linecap="round" />
                        </svg>
                        <span class="nav-label">Order</span>
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <p class="sidebar-db-note">MySQL PDO (1 Koneksi)</p>
                <p class="sidebar-db-sub">config/database.php</p>
            </div>
        </aside>

        <div class="workspace-main">
            <main id="main-content" class="page-container" tabindex="-1">
                <?php if ($flash): ?>
                    <div
                        class="alert <?= $flash['type'] === 'error' ? 'alert-error' : 'alert-success' ?>"
                        role="alert"
                    >
                        <span class="alert-tag"><?= $flash['type'] === 'error' ? 'Gagal' : 'Berhasil' ?></span>
                        <span class="alert-text"><?= e($flash['message']) ?></span>
                    </div>
                <?php endif; ?>

                <?= $content ?>
            </main>

            <footer class="app-footer">
                <span>NiagaDesk (PHP Native MVC)</span>
                <span>Koneksi terpusat di <code>config/database.php</code></span>
            </footer>
        </div>
    </div>

    <dialog class="confirm-dialog" id="confirmDialog" aria-labelledby="confirmDialogTitle" aria-describedby="confirmDialogMessage">
        <div class="confirm-dialog-body">
            <h2 id="confirmDialogTitle" class="confirm-title">Konfirmasi Hapus</h2>
            <p id="confirmDialogMessage" class="confirm-message">Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="confirm-actions">
                <button type="button" class="btn btn-secondary" id="confirmCancelBtn">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmSubmitBtn">Ya, Hapus</button>
            </div>
        </div>
    </dialog>

    <script src="<?= e(asset_url('js/app.js')) ?>" defer></script>
</body>
</html>
