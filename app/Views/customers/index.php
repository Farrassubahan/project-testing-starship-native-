<?php
declare(strict_types=1);
/** @var array $customers */
/** @var string $search */
?>
<section class="page-head">
    <div>
        <h1 class="page-title">Data Pelanggan</h1>
        <p class="page-subtitle">Daftar pelanggan beserta riwayat jumlah order dan total belanja.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(route_url('customers', 'create')) ?>">Tambah Pelanggan</a>
    </div>
</section>

<section class="panel">
    <form method="get" action="index.php" class="filter-bar" role="search" aria-label="Cari pelanggan">
        <input type="hidden" name="page" value="customers">
        <input type="hidden" name="action" value="index">

        <div class="filter-field filter-grow">
            <label for="customer-q" class="sr-only">Cari nama, email, nomor telepon, atau kota</label>
            <input
                type="search"
                id="customer-q"
                name="q"
                value="<?= e($search) ?>"
                placeholder="Cari nama, email, telepon, atau kota..."
            >
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-secondary">Cari</button>
            <?php if ($search !== ''): ?>
                <a class="btn btn-ghost" href="<?= e(route_url('customers', 'index')) ?>">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($customers === []): ?>
        <div class="empty-state">
            <?php if ($search !== ''): ?>
                <p class="empty-title">Pelanggan tidak ditemukan</p>
                <p class="empty-desc">Tidak ada data pelanggan yang sesuai dengan kata kunci "<?= e($search) ?>".</p>
                <a class="btn btn-secondary" href="<?= e(route_url('customers', 'index')) ?>">Tampilkan Semua Pelanggan</a>
            <?php else: ?>
                <p class="empty-title">Belum ada pelanggan terdaftar</p>
                <p class="empty-desc">Tambahkan pelanggan terlebih dahulu untuk membuat transaksi order.</p>
                <a class="btn btn-primary" href="<?= e(route_url('customers', 'create')) ?>">Tambah Pelanggan Pertama</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama &amp; Kontak</th>
                        <th>Kota &amp; Alamat</th>
                        <th class="num">Total Order</th>
                        <th class="num">Total Belanja</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td>
                                <div class="row-main"><?= e($customer['name']) ?></div>
                                <div class="row-sub"><?= e($customer['email']) ?> &middot; <?= e($customer['phone']) ?></div>
                            </td>
                            <td>
                                <div class="row-main"><?= e($customer['city']) ?></div>
                                <div class="row-sub"><?= e($customer['address'] ?: '-') ?></div>
                            </td>
                            <td class="num"><?= (int) $customer['order_count'] ?></td>
                            <td class="num"><?= e(format_rupiah($customer['total_spent'])) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= e(route_url('customers', 'edit', ['id' => $customer['id']])) ?>">Ubah</a>
                                    <form method="post" action="<?= e(route_url('customers', 'delete')) ?>" class="inline-form js-confirm-delete" data-confirm-message="Hapus data pelanggan &quot;<?= e($customer['name']) ?>&quot;?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $customer['id'] ?>">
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
