<?php

/**
 * views/products/form.php
 * Form tambah/edit barang.
 * Variabel dari public/product-form.php:
 *   $id (null = tambah), $errors, $old, $categoryOptions, $supplierOptions, $currentStock
 */
$isEdit     = $id !== null;
$formAction = BASE_URL . '/product-form.php' . ($isEdit ? '?id=' . (int) $id : '');
?>
<div class="row">
    <div class="col-12 col-lg-10 col-xl-8">
        <div class="card">
            <div class="card-header"><?= $isEdit ? 'Edit Barang' : 'Tambah Barang' ?></div>
            <div class="card-body">

                <?php if (isset($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= e($formAction) ?>" novalidate>
                    <?= csrfField() ?>

                    <div class="row">
                        <!-- Kode barang -->
                        <div class="col-md-4 mb-3">
                            <label for="code" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" id="code" name="code" maxlength="50"
                                class="form-control text-uppercase <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['code']) ?>" placeholder="BRG-001" autofocus required>
                            <?php if (isset($errors['code'])): ?>
                                <div class="invalid-feedback"><?= e($errors['code']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Nama barang -->
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" maxlength="150"
                                class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['name']) ?>" required>
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Kategori (dropdown dari database) -->
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id"
                                class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" required>
                                <option value="">-- Pilih kategori --</option>
                                <?php foreach ($categoryOptions as $cat): ?>
                                    <option value="<?= (int) $cat['id'] ?>"
                                        <?= (string) $old['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['category_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['category_id']) ?></div>
                            <?php endif; ?>
                            <?php if (empty($categoryOptions)): ?>
                                <div class="form-text text-danger">
                                    Belum ada kategori. <a href="<?= BASE_URL ?>/category-form.php">Tambah kategori dulu</a>.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Supplier (opsional) -->
                        <div class="col-md-6 mb-3">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select id="supplier_id" name="supplier_id"
                                class="form-select <?= isset($errors['supplier_id']) ? 'is-invalid' : '' ?>">
                                <option value="">-- Tanpa supplier --</option>
                                <?php foreach ($supplierOptions as $sup): ?>
                                    <option value="<?= (int) $sup['id'] ?>"
                                        <?= (string) $old['supplier_id'] === (string) $sup['id'] ? 'selected' : '' ?>>
                                        <?= e($sup['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['supplier_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['supplier_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Satuan -->
                        <div class="col-md-4 mb-3">
                            <label for="unit" class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select id="unit" name="unit"
                                class="form-select <?= isset($errors['unit']) ? 'is-invalid' : '' ?>" required>
                                <option value="">-- Pilih satuan --</option>
                                <?php foreach (ProductController::UNITS as $unit): ?>
                                    <option value="<?= e($unit) ?>" <?= $old['unit'] === $unit ? 'selected' : '' ?>>
                                        <?= e($unit) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['unit'])): ?>
                                <div class="invalid-feedback"><?= e($errors['unit']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Harga -->
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" min="0" step="0.01"
                                class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['price']) ?>" placeholder="15000" required>
                            <?php if (isset($errors['price'])): ?>
                                <div class="invalid-feedback"><?= e($errors['price']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Stok minimum -->
                        <div class="col-md-4 mb-3">
                            <label for="min_stock" class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" id="min_stock" name="min_stock" min="0" step="1"
                                class="form-control <?= isset($errors['min_stock']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['min_stock']) ?>" required>
                            <?php if (isset($errors['min_stock'])): ?>
                                <div class="invalid-feedback"><?= e($errors['min_stock']) ?></div>
                            <?php else: ?>
                                <div class="form-text">Peringatan "Menipis" muncul jika stok &le; angka ini.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Stok: hanya informasi, tidak bisa diubah dari form ini -->
                    <div class="mb-3">
                        <label class="form-label">Stok Saat Ini</label>
                        <input type="text" class="form-control" readonly disabled
                            value="<?= (int) ($currentStock ?? 0) ?>">
                        <div class="form-text">Stok diubah lewat menu Barang Masuk dan Barang Keluar agar tercatat di riwayat.</div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="3" maxlength="1000"
                            class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= e($old['description']) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= e($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="<?= BASE_URL ?>/products.php" class="btn btn-light">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>