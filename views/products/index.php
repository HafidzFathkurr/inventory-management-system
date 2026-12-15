<?php

/**
 * views/products/index.php
 * Tampilan daftar barang.
 * Variabel dari public/products.php:
 *   $search, $categoryId, $pagination, $products, $categoryOptions, $isAdmin
 */
?>
<div class="card">
    <div class="card-header d-flex flex-column flex-lg-row gap-2 justify-content-between align-items-lg-center">
        <span>Daftar Barang</span>

        <div class="d-flex flex-column flex-sm-row gap-2">
            <!-- Form pencarian + filter kategori (metode GET) -->
            <form method="get" class="d-flex flex-column flex-sm-row gap-2">
                <select name="category" class="form-select form-select-sm">
                    <option value="0">Semua kategori</option>
                    <?php foreach ($categoryOptions as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="d-flex gap-2">
                    <input type="search" name="search" class="form-control form-control-sm"
                        placeholder="Cari nama atau kode..." value="<?= e($search) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>/product-form.php" class="btn btn-sm btn-primary text-nowrap">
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
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Supplier</th>
                    <th class="text-end">Harga</th>
                    <th>Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <?= ($search !== '' || $categoryId > 0) ? 'Barang tidak ditemukan.' : 'Belum ada barang.' ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($products as $index => $product): ?>
                    <?php $status = stockStatus((int) $product['stock'], (int) $product['min_stock']); ?>
                    <tr>
                        <td><?= $pagination['offset'] + $index + 1 ?></td>
                        <td><code><?= e($product['code']) ?></code></td>
                        <td class="fw-semibold"><?= e($product['name']) ?></td>
                        <td><span class="badge bg-secondary"><?= e($product['category_name']) ?></span></td>
                        <td><?= e($product['supplier_name'] ?? '-') ?></td>
                        <td class="text-end text-nowrap"><?= e(formatRupiah($product['price'])) ?></td>
                        <td class="text-nowrap">
                            <span class="fw-semibold"><?= (int) $product['stock'] ?></span>
                            <small class="text-muted"><?= e($product['unit']) ?></small>
                            <span class="badge bg-<?= e($status['class']) ?> ms-1"><?= e($status['label']) ?></span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= BASE_URL ?>/product-detail.php?id=<?= (int) $product['id'] ?>"
                                class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($isAdmin): ?>
                                <a href="<?= BASE_URL ?>/product-form.php?id=<?= (int) $product['id'] ?>"
                                    class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= (int) $product['id'] ?>"
                                    data-name="<?= e($product['name']) ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white d-flex flex-column flex-sm-row gap-2 justify-content-between align-items-sm-center">
        <small class="text-muted">Total: <?= (int) $pagination['total_items'] ?> barang</small>
        <?= renderPagination($pagination, ['search' => $search, 'category' => $categoryId]) ?>
    </div>
</div>

<?php
// Modal konfirmasi hapus (memakai ulang partial dari Tahap 4)
if ($isAdmin) {
    $deleteAction = BASE_URL . '/product-delete.php';
    $deleteLabel  = 'barang';
    require __DIR__ . '/../partials/delete-modal.php';
}
?>