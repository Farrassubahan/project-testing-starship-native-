<?php
declare(strict_types=1);
/** @var array $summary */
/** @var array $actionableOrders */
/** @var array $lowStockProducts */
/** @var array $topProducts */

$totalOrdersForBar = max(1, (int) $summary['total_orders']);
$statusBreakdown = [
    ['label' => 'Menunggu', 'count' => $summary['pending_orders'], 'class' => 'fill-pending'],
    ['label' => 'Diproses', 'count' => $summary['processing_orders'], 'class' => 'fill-processing'],
    ['label' => 'Selesai', 'count' => $summary['completed_orders'], 'class' => 'fill-done'],
    ['label' => 'Dibatalkan', 'count' => $summary['cancelled_orders'], 'class' => 'fill-cancelled'],
];
?>
<section class="page-head">
    <div>
        <h1 class="page-title">Dashboard Operasional</h1>
        <p class="page-subtitle">Pantau antrean order yang perlu diproses dan kondisi stok produk dari database.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= e(route_url('products', 'create')) ?>">Tambah Produk</a>
        <a class="btn btn-primary" href="<?= e(route_url('orders', 'create')) ?>">Buat Order Baru</a>
    </div>
</section>

<section class="summary-strip" aria-label="Ringkasan data saat ini">
    <div class="summary-cell summary-cell-emphasis">
        <span class="summary-label">Omzet Order Aktif</span>
        <strong class="summary-value num"><?= e(format_rupiah($summary['active_revenue'])) ?></strong>
        <span class="summary-meta">Dari <?= (int) ($summary['total_orders'] - $summary['cancelled_orders']) ?> order non-batal</span>
    </div>
    <div class="summary-cell">
        <span class="summary-label">Order Menunggu &amp; Diproses</span>
        <strong class="summary-value num"><?= (int) ($summary['pending_orders'] + $summary['processing_orders']) ?></strong>
        <span class="summary-meta">Total <?= (int) $summary['total_orders'] ?> order tercatat</span>
    </div>
    <div class="summary-cell">
        <span class="summary-label">Produk Aktif</span>
        <strong class="summary-value num"><?= (int) $summary['active_products'] ?></strong>
        <span class="summary-meta"><?= (int) $summary['low_stock_count'] ?> produk stok menipis (&le; 10)</span>
    </div>
    <div class="summary-cell">
        <span class="summary-label">Pelanggan Terdaftar</span>
        <strong class="summary-value num"><?= (int) $summary['total_customers'] ?></strong>
        <span class="summary-meta">Basis data pelanggan aktif</span>
    </div>
</section>

<div class="dashboard-split">
    <section class="panel dashboard-primary" aria-labelledby="orders-queue-heading">
        <div class="panel-header">
            <div>
                <h2 id="orders-queue-heading" class="panel-title">Antrean Order Terbaru</h2>
                <p class="panel-desc">Order berstatus menunggu dan diproses ditampilkan paling atas agar cepat ditindaklanjuti.</p>
            </div>
            <a class="btn btn-ghost" href="<?= e(route_url('orders', 'index')) ?>">Lihat Semua Order</a>
        </div>

        <?php if ($actionableOrders === []): ?>
            <div class="empty-state">
                <p class="empty-title">Belum ada order di database</p>
                <p class="empty-desc">Buat order pertama untuk mulai mencatat transaksi pelanggan dan pemotongan stok otomatis.</p>
                <a class="btn btn-primary" href="<?= e(route_url('orders', 'create')) ?>">Buat Order Pertama</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode Order</th>
                            <th>Pelanggan</th>
                            <th>Status</th>
                            <th class="num">Total</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($actionableOrders as $order): ?>
                            <tr>
                                <td>
                                    <a class="row-link num" href="<?= e(route_url('orders', 'detail', ['id' => $order['id']])) ?>">
                                        <?= e($order['order_code']) ?>
                                    </a>
                                    <div class="row-sub"><?= e(format_tanggal($order['order_date'])) ?></div>
                                </td>
                                <td>
                                    <div class="row-main"><?= e($order['customer_name']) ?></div>
                                    <div class="row-sub"><?= e($order['customer_city']) ?> &middot; <?= (int) $order['item_count'] ?> item</div>
                                </td>
                                <td>
                                    <span class="badge <?= e(order_status_class($order['status'])) ?>">
                                        <?= e(order_status_label($order['status'])) ?>
                                    </span>
                                </td>
                                <td class="num"><?= e(format_rupiah($order['total_amount'])) ?></td>
                                <td>
                                    <div class="row-actions">
                                        <?php if ($order['status'] === 'menunggu'): ?>
                                            <form method="post" action="<?= e(route_url('orders', 'updateStatus')) ?>" class="inline-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                                <input type="hidden" name="status" value="diproses">
                                                <input type="hidden" name="return_to" value="dashboard">
                                                <button type="submit" class="btn btn-small btn-primary" data-loading-text="Memproses...">Proses</button>
                                            </form>
                                        <?php elseif ($order['status'] === 'diproses'): ?>
                                            <form method="post" action="<?= e(route_url('orders', 'updateStatus')) ?>" class="inline-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                                <input type="hidden" name="status" value="selesai">
                                                <input type="hidden" name="return_to" value="dashboard">
                                                <button type="submit" class="btn btn-small btn-secondary" data-loading-text="Menyimpan...">Selesaikan</button>
                                            </form>
                                        <?php endif; ?>
                                        <a class="btn btn-small btn-ghost" href="<?= e(route_url('orders', 'detail', ['id' => $order['id']])) ?>">Detail</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="dashboard-aside">
        <section class="panel" aria-labelledby="low-stock-heading">
            <div class="panel-header">
                <div>
                    <h2 id="low-stock-heading" class="panel-title">Produk Perlu Restok</h2>
                    <p class="panel-desc">Produk aktif dengan stok 10 unit atau kurang.</p>
                </div>
                <a class="btn btn-ghost" href="<?= e(route_url('products', 'index')) ?>">Katalog</a>
            </div>

            <?php if ($lowStockProducts === []): ?>
                <div class="empty-state empty-state-compact">
                    <p class="empty-title">Semua stok aman</p>
                    <p class="empty-desc">Tidak ada produk aktif dengan stok 10 unit atau kurang.</p>
                </div>
            <?php else: ?>
                <ul class="stack-list">
                    <?php foreach ($lowStockProducts as $item): ?>
                        <li class="stack-item">
                            <div class="stack-item-info">
                                <span class="stack-item-title"><?= e($item['name']) ?></span>
                                <span class="stack-item-meta num"><?= e($item['sku']) ?> &middot; <?= e(format_rupiah($item['price'])) ?></span>
                            </div>
                            <div class="stack-item-right">
                                <span class="stock-pill <?= (int) $item['stock'] <= 5 ? 'stock-critical' : 'stock-warn' ?> num">
                                    Sisa <?= (int) $item['stock'] ?> <?= e($item['unit']) ?>
                                </span>
                                <a class="text-link" href="<?= e(route_url('products', 'edit', ['id' => $item['id']])) ?>">Ubah Stok</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="panel" aria-labelledby="status-dist-heading">
            <div class="panel-header">
                <div>
                    <h2 id="status-dist-heading" class="panel-title">Distribusi Status Order Saat Ini</h2>
                    <p class="panel-desc">Proporsi jumlah order per tahap penyelesaian.</p>
                </div>
            </div>

            <?php if ((int) $summary['total_orders'] === 0): ?>
                <p class="muted-note">Belum ada order untuk dihitung distribusinya.</p>
            <?php else: ?>
                <ul class="bar-list">
                    <?php foreach ($statusBreakdown as $row): ?>
                        <?php $pct = round(((int) $row['count'] / $totalOrdersForBar) * 100, 1); ?>
                        <li class="bar-row">
                            <div class="bar-row-top">
                                <span><?= e($row['label']) ?></span>
                                <span class="num"><?= (int) $row['count'] ?> order (<?= $pct ?>%)</span>
                            </div>
                            <div class="bar-track" aria-hidden="true">
                                <div class="bar-fill <?= e($row['class']) ?>" style="width: <?= $pct ?>%"></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="panel" aria-labelledby="top-products-heading">
            <div class="panel-header">
                <div>
                    <h2 id="top-products-heading" class="panel-title">Produk Paling Sering Dipesan</h2>
                    <p class="panel-desc">Dihitung dari item order yang tidak dibatalkan.</p>
                </div>
            </div>

            <?php if ($topProducts === []): ?>
                <p class="muted-note">Belum ada penjualan tercatat dari order aktif.</p>
            <?php else: ?>
                <ul class="stack-list">
                    <?php foreach ($topProducts as $tp): ?>
                        <li class="stack-item">
                            <div class="stack-item-info">
                                <span class="stack-item-title"><?= e($tp['name']) ?></span>
                                <span class="stack-item-meta"><?= e($tp['category']) ?> &middot; <?= (int) $tp['total_sold'] ?> terjual</span>
                            </div>
                            <strong class="num"><?= e(format_rupiah($tp['revenue'])) ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>
