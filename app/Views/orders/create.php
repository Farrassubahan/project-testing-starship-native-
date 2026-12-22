<?php
declare(strict_types=1);
/** @var array $customers */
/** @var array $products */
/** @var array $old */
/** @var array $errors */

$hasPrereq = $customers !== [] && $products !== [];
?>
<section class="page-head">
    <div>
        <h1 class="page-title">Buat Order Baru</h1>
        <p class="page-subtitle">Pilih pelanggan dan item produk. Stok akan dikurangi otomatis saat order tersimpan.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-ghost" href="<?= e(route_url('orders', 'index')) ?>">Kembali ke Daftar</a>
    </div>
</section>

<?php if (!$hasPrereq): ?>
    <section class="panel">
        <div class="empty-state">
            <p class="empty-title">Data master belum siap untuk membuat order</p>
            <p class="empty-desc">
                Order membutuhkan minimal 1 pelanggan dan 1 produk aktif dengan stok lebih dari 0.
            </p>
            <div class="page-actions">
                <?php if ($customers === []): ?>
                    <a class="btn btn-primary" href="<?= e(route_url('customers', 'create')) ?>">Tambah Pelanggan</a>
                <?php endif; ?>
                <?php if ($products === []): ?>
                    <a class="btn btn-primary" href="<?= e(route_url('products', 'create')) ?>">Tambah Produk Aktif</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php else: ?>
    <section class="panel form-panel">
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-error" role="alert">
                <span class="alert-tag">Gagal</span>
                <span class="alert-text"><?= e($errors['general']) ?></span>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= e(route_url('orders', 'store')) ?>" class="entity-form" id="orderCreateForm" novalidate>
            <?= csrf_field() ?>

            <div class="form-grid">
                <div class="form-field">
                    <label for="customer_id">Pelanggan <span class="req">*</span></label>
                    <select
                        id="customer_id"
                        name="customer_id"
                        required
                        <?= isset($errors['customer_id']) ? 'aria-invalid="true" aria-describedby="customer-error"' : '' ?>
                    >
                        <option value="">Pilih pelanggan...</option>
                        <?php foreach ($customers as $cust): ?>
                            <option value="<?= (int) $cust['id'] ?>" <?= (string) $old['customer_id'] === (string) $cust['id'] ? 'selected' : '' ?>>
                                <?= e($cust['name']) ?> (<?= e($cust['city']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['customer_id'])): ?>
                        <p id="customer-error" class="field-error" role="alert"><?= e($errors['customer_id']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="status">Status Awal <span class="req">*</span></label>
                    <select id="status" name="status">
                        <option value="menunggu" <?= $old['status'] === 'menunggu' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                        <option value="diproses" <?= $old['status'] === 'diproses' ? 'selected' : '' ?>>Langsung Diproses</option>
                        <option value="selesai" <?= $old['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
            </div>

            <div class="order-items-section">
                <div class="order-items-head">
                    <div>
                        <h2 class="section-mini-title">Item Produk</h2>
                        <p class="section-mini-desc">Tambahkan satu atau beberapa produk untuk order ini.</p>
                    </div>
                    <button type="button" class="btn btn-secondary btn-small" id="addOrderItemBtn">Tambah Baris Item</button>
                </div>

                <?php if (isset($errors['items'])): ?>
                    <p class="field-error" role="alert"><?= e($errors['items']) ?></p>
                <?php endif; ?>

                <div class="order-items-list" id="orderItemsContainer">
                    <?php foreach ($old['items'] as $idx => $line): ?>
                        <div class="order-item-row">
                            <div class="order-item-product">
                                <label for="item-product-<?= (int) $idx ?>">Produk</label>
                                <select id="item-product-<?= (int) $idx ?>" name="product_id[]" class="js-item-select" required>
                                    <option value="" data-price="0" data-stock="0">Pilih produk...</option>
                                    <?php foreach ($products as $prod): ?>
                                        <option
                                            value="<?= (int) $prod['id'] ?>"
                                            data-price="<?= e((string) $prod['price']) ?>"
                                            data-stock="<?= (int) $prod['stock'] ?>"
                                            <?= (string) ($line['product_id'] ?? '') === (string) $prod['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($prod['name']) ?> - <?= e(format_rupiah($prod['price'])) ?> (Stok: <?= (int) $prod['stock'] ?> <?= e($prod['unit']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="order-item-qty">
                                <label for="item-qty-<?= (int) $idx ?>">Jumlah</label>
                                <input
                                    type="number"
                                    id="item-qty-<?= (int) $idx ?>"
                                    name="quantity[]"
                                    class="js-item-qty"
                                    min="1"
                                    value="<?= (int) ($line['quantity'] ?? 1) ?>"
                                    required
                                >
                            </div>
                            <div class="order-item-subtotal">
                                <span class="subtotal-label">Subtotal</span>
                                <strong class="num js-item-subtotal">Rp 0</strong>
                            </div>
                            <div class="order-item-remove">
                                <button type="button" class="btn btn-small btn-danger-outline js-remove-item" aria-label="Hapus baris item">Hapus</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="order-total-bar">
                    <span>Estimasi Total Order</span>
                    <strong id="orderGrandTotal" class="num">Rp 0</strong>
                </div>
            </div>

            <div class="form-field">
                <label for="notes">Catatan Order</label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="2"
                    placeholder="Instruksi pengiriman atau catatan pembayaran..."
                ><?= e((string) $old['notes']) ?></textarea>
            </div>

            <div class="form-actions">
                <a class="btn btn-secondary" href="<?= e(route_url('orders', 'index')) ?>">Batal</a>
                <button type="submit" class="btn btn-primary" data-loading-text="Membuat Order...">Simpan Order</button>
            </div>
        </form>
    </section>

    <template id="orderItemTemplate">
        <div class="order-item-row">
            <div class="order-item-product">
                <label>Produk</label>
                <select name="product_id[]" class="js-item-select" required>
                    <option value="" data-price="0" data-stock="0">Pilih produk...</option>
                    <?php foreach ($products as $prod): ?>
                        <option
                            value="<?= (int) $prod['id'] ?>"
                            data-price="<?= e((string) $prod['price']) ?>"
                            data-stock="<?= (int) $prod['stock'] ?>"
                        >
                            <?= e($prod['name']) ?> - <?= e(format_rupiah($prod['price'])) ?> (Stok: <?= (int) $prod['stock'] ?> <?= e($prod['unit']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="order-item-qty">
                <label>Jumlah</label>
                <input type="number" name="quantity[]" class="js-item-qty" min="1" value="1" required>
            </div>
            <div class="order-item-subtotal">
                <span class="subtotal-label">Subtotal</span>
                <strong class="num js-item-subtotal">Rp 0</strong>
            </div>
            <div class="order-item-remove">
                <button type="button" class="btn btn-small btn-danger-outline js-remove-item" aria-label="Hapus baris item">Hapus</button>
            </div>
        </div>
    </template>
<?php endif; ?>
