<?php
declare(strict_types=1);
/** @var string $mode */
/** @var array $product */
/** @var array $errors */
/** @var array $categories */

$isEdit = $mode === 'edit';
$formAction = $isEdit ? route_url('products', 'update') : route_url('products', 'store');
?>
<section class="page-head">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Ubah Data Produk' : 'Tambah Produk Baru' ?></h1>
        <p class="page-subtitle">Isi informasi produk dengan lengkap sebelum menyimpan ke katalog.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-ghost" href="<?= e(route_url('products', 'index')) ?>">Kembali ke Daftar</a>
    </div>
</section>

<section class="panel form-panel">
    <form method="post" action="<?= e($formAction) ?>" class="entity-form" novalidate>
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-field">
                <label for="sku">Kode SKU <span class="req">*</span></label>
                <input
                    type="text"
                    id="sku"
                    name="sku"
                    value="<?= e((string) $product['sku']) ?>"
                    placeholder="Contoh: KOP-003"
                    required
                    maxlength="40"
                    <?= isset($errors['sku']) ? 'aria-invalid="true" aria-describedby="sku-error"' : '' ?>
                >
                <?php if (isset($errors['sku'])): ?>
                    <p id="sku-error" class="field-error" role="alert"><?= e($errors['sku']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="status">Status Penjualan <span class="req">*</span></label>
                <select id="status" name="status">
                    <option value="aktif" <?= ($product['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif (bisa dipesan)</option>
                    <option value="nonaktif" <?= ($product['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif (arsip)</option>
                </select>
            </div>

            <div class="form-field form-span-2">
                <label for="name">Nama Produk <span class="req">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= e((string) $product['name']) ?>"
                    placeholder="Contoh: Biji Kopi Arabika Toraja 250g"
                    required
                    maxlength="150"
                    <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>
                >
                <?php if (isset($errors['name'])): ?>
                    <p id="name-error" class="field-error" role="alert"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="category">Kategori <span class="req">*</span></label>
                <input
                    type="text"
                    id="category"
                    name="category"
                    list="category-suggestions"
                    value="<?= e((string) $product['category']) ?>"
                    placeholder="Contoh: Minuman, Merchandise"
                    required
                    maxlength="80"
                    <?= isset($errors['category']) ? 'aria-invalid="true" aria-describedby="category-error"' : '' ?>
                >
                <datalist id="category-suggestions">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <?php if (isset($errors['category'])): ?>
                    <p id="category-error" class="field-error" role="alert"><?= e($errors['category']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="price">Harga Satuan (Rp) <span class="req">*</span></label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    value="<?= e((string) $product['price']) ?>"
                    placeholder="0"
                    min="0"
                    step="100"
                    required
                    <?= isset($errors['price']) ? 'aria-invalid="true" aria-describedby="price-error"' : '' ?>
                >
                <?php if (isset($errors['price'])): ?>
                    <p id="price-error" class="field-error" role="alert"><?= e($errors['price']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="stock">Jumlah Stok <span class="req">*</span></label>
                <input
                    type="number"
                    id="stock"
                    name="stock"
                    value="<?= e((string) $product['stock']) ?>"
                    min="0"
                    step="1"
                    required
                    <?= isset($errors['stock']) ? 'aria-invalid="true" aria-describedby="stock-error"' : '' ?>
                >
                <?php if (isset($errors['stock'])): ?>
                    <p id="stock-error" class="field-error" role="alert"><?= e($errors['stock']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="unit">Satuan Unit <span class="req">*</span></label>
                <input
                    type="text"
                    id="unit"
                    name="unit"
                    value="<?= e((string) $product['unit']) ?>"
                    placeholder="Contoh: pcs, pack, botol"
                    required
                    maxlength="30"
                    <?= isset($errors['unit']) ? 'aria-invalid="true" aria-describedby="unit-error"' : '' ?>
                >
                <?php if (isset($errors['unit'])): ?>
                    <p id="unit-error" class="field-error" role="alert"><?= e($errors['unit']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field form-span-2">
                <label for="description">Deskripsi Singkat</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Catatan spesifikasi, varian, atau kemasan produk..."
                ><?= e((string) ($product['description'] ?? '')) ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(route_url('products', 'index')) ?>">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?>
            </button>
        </div>
    </form>
</section>
