<?php
declare(strict_types=1);
/** @var array $products */
/** @var array $categories */
/** @var array $filters */

$hasFilters = $filters['q'] !== '' || $filters['category'] !== '' || $filters['status'] !== '';
?>
<section class="page-head">
    <div>
        <h1 class="page-title">Katalog Produk</h1>
        <p class="page-subtitle">Kelola daftar produk, harga jual, kategori, dan ketersediaan stok.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(route_url('products', 'create')) ?>">Tambah Produk</a>
    </div>
</section>

<section class="panel">
    <form method="get" action="index.php" class="filter-bar" role="search" aria-label="Filter katalog produk">
        <input type="hidden" name="page" value="products">
        <input type="hidden" name="action" value="index">

        <div class="filter-field filter-grow">
            <label for="filter-q" class="sr-only">Cari nama atau SKU produk</label>
            <input
                type="search"
                id="filter-q"
                name="q"
                value="<?= e($filters['q']) ?>"
                placeholder="Cari nama produk atau SKU..."
            >
        </div>

        <div class="filter-field">
            <label for="filter-category" class="sr-only">Kategori</label>
            <select id="filter-category" name="category">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat) ?>" <?= $filters['category'] === $cat ? 'selected' : '' ?>>
                        <?= e($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-field">
            <label for="filter-status" class="sr-only">Status</label>
            <select id="filter-status" name="status">
                <option value="">Semua Status</option>
                <option value="aktif" <?= $filters['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $filters['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-secondary">Terapkan</button>
            <?php if ($hasFilters): ?>
                <a class="btn btn-ghost" href="<?= e(route_url('products', 'index')) ?>">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($products === []): ?>
        <div class="empty-state">
            <?php if ($hasFilters): ?>
                <p class="empty-title">Tidak ada produk yang cocok dengan filter</p>
                <p class="empty-desc">Coba ubah kata kunci pencarian atau hapus filter kategori dan status.</p>
                <a class="btn btn-secondary" href="<?= e(route_url('products', 'index')) ?>">Tampilkan Semua Produk</a>
            <?php else: ?>
                <p class="empty-title">Katalog produk masih kosong</p>
                <p class="empty-desc">Tambahkan produk pertama agar bisa dipilih saat membuat order pelanggan.</p>
                <a class="btn btn-primary" href="<?= e(route_url('products', 'create')) ?>">Tambah Produk Pertama</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>SKU &amp; Nama Produk</th>
                        <th>Kategori</th>
                        <th class="num">Harga</th>
                        <th class="num">Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div class="row-main"><?= e($product['name']) ?></div>
                                <div class="row-sub num"><?= e($product['sku']) ?></div>
                            </td>
                            <td><?= e($product['category']) ?></td>
                            <td class="num"><?= e(format_rupiah($product['price'])) ?></td>
                            <td class="num">
                                <span class="<?= (int) $product['stock'] <= 10 && $product['status'] === 'aktif' ? 'text-warn' : '' ?>">
                                    <?= (int) $product['stock'] ?> <?= e($product['unit']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $product['status'] === 'aktif' ? 'badge-done' : 'badge-neutral' ?>">
                                    <?= $product['status'] === 'aktif' ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= e(route_url('products', 'edit', ['id' => $product['id']])) ?>">Ubah</a>
                                    <form method="post" action="<?= e(route_url('products', 'delete')) ?>" class="inline-form js-confirm-delete" data-confirm-message="Hapus produk &quot;<?= e($product['name']) ?>&quot;? Data yang dihapus tidak bisa dikembalikan.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                        <button type="submit" class="btn btn-small btn-danger-outline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
