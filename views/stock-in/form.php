<?php

/**
 * views/stock-in/form.php
 * Form pencatatan barang masuk.
 * Variabel dari public/stock-in-form.php: $errors, $old, $productOptions
 */
?>
<div class="row">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="card">
            <div class="card-header">Catat Barang Masuk</div>
            <div class="card-body">

                <?php if (isset($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>

                <?php if (empty($productOptions)): ?>
                    <div class="alert alert-warning mb-0">
                        Belum ada data barang. Barang harus didaftarkan dulu oleh admin di menu
                        <a href="<?= BASE_URL ?>/products.php">Barang</a>.
                    </div>
                <?php else: ?>

                    <!-- data-mode="in" dibaca oleh stock-form.js untuk pratinjau stok -->
                    <form method="post" action="<?= BASE_URL ?>/stock-in-form.php"
                        id="stockForm" data-mode="in" novalidate>
                        <?= csrfField() ?>

                        <div class="mb-3">
                            <label for="product_id" class="form-label">Barang <span class="text-danger">*</span></label>
                            <select id="product_id" name="product_id"
                                class="form-select <?= isset($errors['product_id']) ? 'is-invalid' : '' ?>" required>
                                <option value="">-- Pilih barang --</option>
                                <?php foreach ($productOptions as $product): ?>
                                    <option value="<?= (int) $product['id'] ?>"
                                        data-stock="<?= (int) $product['stock'] ?>"
                                        data-unit="<?= e($product['unit']) ?>"
                                        <?= (string) $old['product_id'] === (string) $product['id'] ? 'selected' : '' ?>>
                                        <?= e($product['code'] . ' - ' . $product['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['product_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['product_id']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                                <input type="number" id="quantity" name="quantity" min="1" step="1"
                                    class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>"
                                    value="<?= e($old['quantity']) ?>" required>
                                <?php if (isset($errors['quantity'])): ?>
                                    <div class="invalid-feedback"><?= e($errors['quantity']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="transaction_date" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" id="transaction_date" name="transaction_date"
                                    max="<?= e(date('Y-m-d')) ?>"
                                    class="form-control <?= isset($errors['transaction_date']) ? 'is-invalid' : '' ?>"
                                    value="<?= e($old['transaction_date']) ?>" required>
                                <?php if (isset($errors['transaction_date'])): ?>
                                    <div class="invalid-feedback"><?= e($errors['transaction_date']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Pratinjau stok: diisi oleh JavaScript, hanya sebagai bantuan -->
                        <div id="stockPreview" class="small fw-semibold mb-3" aria-live="polite"></div>

                        <div class="mb-4">
                            <label for="note" class="form-label">Catatan</label>
                            <input type="text" id="note" name="note" maxlength="255"
                                class="form-control <?= isset($errors['note']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['note']) ?>" placeholder="Contoh: Pembelian dari supplier">
                            <?php if (isset($errors['note'])): ?>
                                <div class="invalid-feedback"><?= e($errors['note']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Simpan
                            </button>
                            <a href="<?= BASE_URL ?>/stock-in.php" class="btn btn-light">Batal</a>
                        </div>
                    </form>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>