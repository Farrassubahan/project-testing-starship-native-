<?php
declare(strict_types=1);
/** @var array $order */
?>
<section class="page-head">
    <div>
        <h1 class="page-title num">Order <?= e($order['order_code']) ?></h1>
        <p class="page-subtitle">Dibuat pada <?= e(format_tanggal($order['order_date'])) ?></p>
    </div>
    <div class="page-actions">
        <a class="btn btn-ghost" href="<?= e(route_url('orders', 'index')) ?>">Kembali ke Daftar Order</a>
    </div>
</section>

<div class="detail-grid">
    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">Rincian Item Pesanan</h2>
            <span class="badge <?= e(order_status_class($order['status'])) ?>">
                <?= e(order_status_label($order['status'])) ?>
            </span>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="num">Harga Satuan</th>
                        <th class="num">Jumlah</th>
                        <th class="num">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td>
                                <div class="row-main"><?= e($item['product_name']) ?></div>
                                <div class="row-sub num"><?= e($item['sku']) ?></div>
                            </td>
                            <td class="num"><?= e(format_rupiah($item['unit_price'])) ?></td>
                            <td class="num"><?= (int) $item['quantity'] ?> <?= e($item['unit']) ?></td>
                            <td class="num"><?= e(format_rupiah($item['subtotal'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="table-total-row">
                        <td colspan="3">Total Tagihan</td>
                        <td class="num"><?= e(format_rupiah($order['total_amount'])) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="customer-box">
            <h3 class="section-mini-title">Informasi Pelanggan</h3>
            <dl class="info-dl">
                <div>
                    <dt>Nama</dt>
                    <dd><?= e($order['customer_name']) ?></dd>
                </div>
                <div>
                    <dt>Kontak</dt>
                    <dd><?= e($order['customer_phone']) ?> &middot; <?= e($order['customer_email']) ?></dd>
                </div>
                <div>
                    <dt>Alamat</dt>
                    <dd><?= e(($order['customer_address'] ?: '-') . ', ' . $order['customer_city']) ?></dd>
                </div>
            </dl>
        </div>
    </section>

    <aside class="panel">
        <h2 class="panel-title">Perbarui Status &amp; Catatan</h2>
        <p class="panel-desc">Mengubah status menjadi Dibatalkan akan mengembalikan stok item ke katalog.</p>

        <form method="post" action="<?= e(route_url('orders', 'updateStatus')) ?>" class="entity-form">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
            <input type="hidden" name="return_to" value="detail">

            <div class="form-field">
                <label for="status">Status Order</label>
                <select id="status" name="status">
                    <?php foreach (OrderModel::VALID_STATUSES as $st): ?>
                        <option value="<?= e($st) ?>" <?= $order['status'] === $st ? 'selected' : '' ?>>
                            <?= e(order_status_label($st)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-field">
                <label for="notes">Catatan Order</label>
                <textarea id="notes" name="notes" rows="4" placeholder="Tambahkan catatan pengiriman atau alasan pembatalan..."><?= e((string) ($order['notes'] ?? '')) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block" data-loading-text="Menyimpan...">Simpan Perubahan Status</button>
        </form>

        <hr class="panel-divider">

        <form method="post" action="<?= e(route_url('orders', 'delete')) ?>" class="js-confirm-delete" data-confirm-message="Hapus permanen order <?= e($order['order_code']) ?>?">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
            <button type="submit" class="btn btn-danger-outline btn-block">Hapus Order Ini</button>
        </form>
    </aside>
</div>
