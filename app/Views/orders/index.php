<?php
declare(strict_types=1);
/** @var array $orders */
/** @var array $filters */

$hasFilters = $filters['q'] !== '' || $filters['status'] !== '';
?>
<section class="page-head">
    <div>
        <h1 class="page-title">Daftar Order</h1>
        <p class="page-subtitle">Pantau seluruh transaksi pesanan, status pemrosesan, dan nominal tagihan.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= e(route_url('orders', 'create')) ?>">Buat Order Baru</a>
    </div>
</section>

<section class="panel">
    <form method="get" action="index.php" class="filter-bar" role="search" aria-label="Filter daftar order">
        <input type="hidden" name="page" value="orders">
        <input type="hidden" name="action" value="index">

        <div class="filter-field filter-grow">
            <label for="order-q" class="sr-only">Cari kode order atau nama pelanggan</label>
            <input
                type="search"
                id="order-q"
                name="q"
                value="<?= e($filters['q']) ?>"
                placeholder="Cari kode order, nama pelanggan, atau catatan..."
            >
        </div>

        <div class="filter-field">
            <label for="order-status" class="sr-only">Status Order</label>
            <select id="order-status" name="status">
                <option value="">Semua Status</option>
                <?php foreach (OrderModel::VALID_STATUSES as $st): ?>
                    <option value="<?= e($st) ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>>
                        <?= e(order_status_label($st)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn btn-secondary">Terapkan</button>
            <?php if ($hasFilters): ?>
                <a class="btn btn-ghost" href="<?= e(route_url('orders', 'index')) ?>">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if ($orders === []): ?>
        <div class="empty-state">
            <?php if ($hasFilters): ?>
                <p class="empty-title">Tidak ada order yang cocok dengan filter</p>
                <p class="empty-desc">Coba pilih status lain atau hapus kata kunci pencarian.</p>
                <a class="btn btn-secondary" href="<?= e(route_url('orders', 'index')) ?>">Tampilkan Semua Order</a>
            <?php else: ?>
                <p class="empty-title">Belum ada transaksi order</p>
                <p class="empty-desc">Buat order pertama untuk menghubungkan data pelanggan dengan produk di katalog.</p>
                <a class="btn btn-primary" href="<?= e(route_url('orders', 'create')) ?>">Buat Order Pertama</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode &amp; Tanggal</th>
                        <th>Pelanggan</th>
                        <th class="num">Qty Item</th>
                        <th class="num">Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <a class="row-link num" href="<?= e(route_url('orders', 'detail', ['id' => $order['id']])) ?>">
                                    <?= e($order['order_code']) ?>
                                </a>
                                <div class="row-sub"><?= e(format_tanggal($order['order_date'])) ?></div>
                            </td>
                            <td>
                                <div class="row-main"><?= e($order['customer_name']) ?></div>
                                <div class="row-sub"><?= e($order['customer_city']) ?></div>
                            </td>
                            <td class="num"><?= (int) $order['total_qty'] ?></td>
                            <td class="num"><?= e(format_rupiah($order['total_amount'])) ?></td>
                            <td>
                                <span class="badge <?= e(order_status_class($order['status'])) ?>">
                                    <?= e(order_status_label($order['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-small btn-secondary" href="<?= e(route_url('orders', 'detail', ['id' => $order['id']])) ?>">Detail</a>
                                    <form method="post" action="<?= e(route_url('orders', 'delete')) ?>" class="inline-form js-confirm-delete" data-confirm-message="Hapus order <?= e($order['order_code']) ?>? Jika belum dibatalkan, stok produk akan dikembalikan.">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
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
