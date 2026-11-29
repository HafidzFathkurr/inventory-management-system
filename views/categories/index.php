<?php

/**
 * views/categories/index.php
 * Tampilan daftar kategori.
 * Variabel dari public/categories.php:
 *   $search, $pagination, $categories, $isAdmin
 */
?>
<div class="card">
    <div class="card-header d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <span>Daftar Kategori</span>

        <div class="d-flex gap-2">
            <!-- Form pencarian (metode GET: kata kunci muncul di URL) -->
            <form method="get" class="d-flex gap-2">
                <input type="search" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama kategori..." value="<?= e($search) ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>/category-form.php" class="btn btn-sm btn-primary text-nowrap">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Barang</th>
                    <?php if ($isAdmin): ?>
                        <th class="text-end">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="<?= $isAdmin ? 5 : 4 ?>" class="text-center text-muted py-4">
                            <?= $search !== '' ? 'Kategori tidak ditemukan.' : 'Belum ada kategori.' ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($categories as $index => $category): ?>
                    <tr>
                        <!-- Nomor urut melanjutkan dari halaman sebelumnya -->
                        <td><?= $pagination['offset'] + $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($category['name']) ?></td>
                        <td><?= e($category['description'] ?? '-') ?></td>
                        <td class="text-center">
                            <span class="badge bg-secondary"><?= (int) $category['product_count'] ?></span>
                        </td>
                        <?php if ($isAdmin): ?>
                            <td class="text-end text-nowrap">
                                <a href="<?= BASE_URL ?>/category-form.php?id=<?= (int) $category['id'] ?>"
                                    class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= (int) $category['id'] ?>"
                                    data-name="<?= e($category['name']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white d-flex flex-column flex-sm-row gap-2 justify-content-between align-items-sm-center">
        <small class="text-muted">Total: <?= (int) $pagination['total_items'] ?> kategori</small>
        <?= renderPagination($pagination, ['search' => $search]) ?>
    </div>
</div>

<?php
// Modal konfirmasi hapus hanya perlu untuk admin
if ($isAdmin) {
    $deleteAction = BASE_URL . '/category-delete.php';
    $deleteLabel  = 'kategori';
    require __DIR__ . '/../partials/delete-modal.php';
}
?>