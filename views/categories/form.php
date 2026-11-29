<?php

/**
 * views/categories/form.php
 * Form tambah/edit kategori.
 * Variabel dari public/category-form.php:
 *   $id (null = tambah), $errors, $old
 */
$isEdit     = $id !== null;
$formAction = BASE_URL . '/category-form.php' . ($isEdit ? '?id=' . (int) $id : '');
?>
<div class="row">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="card">
            <div class="card-header"><?= $isEdit ? 'Edit Kategori' : 'Tambah Kategori' ?></div>
            <div class="card-body">

                <?php if (isset($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= e($formAction) ?>" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" maxlength="100"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['name']) ?>" autofocus required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="3" maxlength="500"
                            class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= e($old['description']) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= e($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan
                        </button>
                        <a href="<?= BASE_URL ?>/categories.php" class="btn btn-light">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>