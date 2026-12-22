<?php
declare(strict_types=1);
/** @var string $mode */
/** @var array $customer */
/** @var array $errors */

$isEdit = $mode === 'edit';
$formAction = $isEdit ? route_url('customers', 'update') : route_url('customers', 'store');
?>
<section class="page-head">
    <div>
        <h1 class="page-title"><?= $isEdit ? 'Ubah Data Pelanggan' : 'Tambah Pelanggan Baru' ?></h1>
        <p class="page-subtitle">Lengkapi kontak dan alamat pengiriman pelanggan.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-ghost" href="<?= e(route_url('customers', 'index')) ?>">Kembali ke Daftar</a>
    </div>
</section>

<section class="panel form-panel">
    <form method="post" action="<?= e($formAction) ?>" class="entity-form" novalidate>
        <?= csrf_field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $customer['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-field form-span-2">
                <label for="name">Nama Lengkap / Nama Usaha <span class="req">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= e((string) $customer['name']) ?>"
                    placeholder="Masukkan nama pelanggan atau toko"
                    required
                    maxlength="120"
                    <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>
                >
                <?php if (isset($errors['name'])): ?>
                    <p id="name-error" class="field-error" role="alert"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="email">Alamat Email <span class="req">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e((string) $customer['email']) ?>"
                    placeholder="nama@pelanggan.id"
                    required
                    maxlength="150"
                    <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>
                >
                <?php if (isset($errors['email'])): ?>
                    <p id="email-error" class="field-error" role="alert"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="phone">Nomor Telepon / WhatsApp <span class="req">*</span></label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?= e((string) $customer['phone']) ?>"
                    placeholder="08xxxxxxxxxx"
                    required
                    maxlength="30"
                    <?= isset($errors['phone']) ? 'aria-invalid="true" aria-describedby="phone-error"' : '' ?>
                >
                <?php if (isset($errors['phone'])): ?>
                    <p id="phone-error" class="field-error" role="alert"><?= e($errors['phone']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field form-span-2">
                <label for="city">Kota / Kabupaten <span class="req">*</span></label>
                <input
                    type="text"
                    id="city"
                    name="city"
                    value="<?= e((string) $customer['city']) ?>"
                    placeholder="Contoh: Bandung, Surabaya"
                    required
                    maxlength="80"
                    <?= isset($errors['city']) ? 'aria-invalid="true" aria-describedby="city-error"' : '' ?>
                >
                <?php if (isset($errors['city'])): ?>
                    <p id="city-error" class="field-error" role="alert"><?= e($errors['city']) ?></p>
                <?php endif; ?>
            </div>

            <div class="form-field form-span-2">
                <label for="address">Alamat Lengkap</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    placeholder="Nama jalan, nomor gedung, kecamatan..."
                ><?= e((string) ($customer['address'] ?? '')) ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(route_url('customers', 'index')) ?>">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Pelanggan' ?>
            </button>
        </div>
    </form>
</section>
