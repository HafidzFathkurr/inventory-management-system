<?php

/**
 * views/suppliers/form.php
 * Form tambah/edit supplier.
 * Variabel dari public/supplier-form.php:
 *   $id (null = tambah), $errors, $old
 */
$isEdit     = $id !== null;
$formAction = BASE_URL . '/supplier-form.php' . ($isEdit ? '?id=' . (int) $id : '');
?>
<div class="row">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card">
            <div class="card-header"><?= $isEdit ? 'Edit Supplier' : 'Tambah Supplier' ?></div>
            <div class="card-body">

                <?php if (isset($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= e($formAction) ?>" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" maxlength="150"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['name']) ?>" autofocus required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="contact_person" class="form-label">Nama Kontak</label>
                            <input type="text" id="contact_person" name="contact_person" maxlength="100"
                                class="form-control <?= isset($errors['contact_person']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['contact_person']) ?>">
                            <?php if (isset($errors['contact_person'])): ?>
                                <div class="invalid-feedback"><?= e($errors['contact_person']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Telepon</label>
                            <input type="text" id="phone" name="phone" maxlength="30" inputmode="tel"
                                class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                                value="<?= e($old['phone']) ?>" placeholder="Contoh: 0812-3456-7890">
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?= e($errors['phone']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" name="email" maxlength="100" inputmode="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['email']) ?>" placeholder="nama@contoh.com">
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea id="address" name="address" rows="3" maxlength="500"
                            class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"><?= e($old['address']) ?></textarea>
                        <?php if (isset($errors['address'])): ?>
                            <div class="invalid-feedback"><?= e($errors['address']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="<?= BASE_URL ?>/suppliers.php" class="btn btn-light">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>