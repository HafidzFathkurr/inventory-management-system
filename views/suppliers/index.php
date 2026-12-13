<?php

/**
 * views/suppliers/index.php
 * Tampilan daftar supplier.
 * Variabel dari public/suppliers.php:
 *   $search, $pagination, $suppliers, $isAdmin
 */
?>
<div class="card">
    <div class="card-header d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <span>Daftar Supplier</span>

        <div class="d-flex gap-2">
            <form method="get" class="d-flex gap-2">
                <input type="search" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama, kontak, atau telepon..." value="<?= e($search) ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <?php if ($isAdmin): ?>
                <a href="<?= BASE_URL ?>/supplier-form.php" class="btn btn-sm btn-primary text-nowrap">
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
                    <th>Nama Supplier</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th class="text-center">Jumlah Barang</th>
                    <?php if ($isAdmin): ?>
                        <th class="text-end">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($suppliers)): ?>
                    <tr>
                        <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center text-muted py-4">
                            <?= $search !== '' ? 'Supplier tidak ditemukan.' : 'Belum ada supplier.' ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($suppliers as $index => $supplier): ?>
                    <tr>
                        <td><?= $pagination['offset'] + $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($supplier['name']) ?></td>

                        <!-- Informasi kontak: nama kontak, telepon, email -->
                        <td>
                            <?php if ($supplier['contact_person']): ?>
                                <div><i class="bi bi-person text-muted"></i> <?= e($supplier['contact_person']) ?></div>
                            <?php endif; ?>

                            <?php if ($supplier['phone']): ?>
                                <?php $telNumber = preg_replace('/[^0-9+]/', '', $supplier['phone']); ?>
                                <div>
                                    <i class="bi bi-telephone text-muted"></i>
                                    <a href="tel:<?= e($telNumber) ?>" class="text-decoration-none"><?= e($supplier['phone']) ?></a>
                                </div>
                            <?php endif; ?>

                            <?php if ($supplier['email']): ?>
                                <div>
                                    <i class="bi bi-envelope text-muted"></i>
                                    <a href="mailto:<?= e($supplier['email']) ?>" class="text-decoration-none"><?= e($supplier['email']) ?></a>
                                </div>
                            <?php endif; ?>

                            <?php if (!$supplier['contact_person'] && !$supplier['phone'] && !$supplier['email']): ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-break"><?= e($supplier['address'] ?? '-') ?></td>
                        <td class="text-center">
                            <span class="badge bg-secondary"><?= (int) $supplier['product_count'] ?></span>
                        </td>

                        <?php if ($isAdmin): ?>
                            <td class="text-end text-nowrap">
                                <a href="<?= BASE_URL ?>/supplier-form.php?id=<?= (int) $supplier['id'] ?>"
                                    class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= (int) $supplier['id'] ?>"
                                    data-name="<?= e($supplier['name']) ?>">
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
        <small class="text-muted">Total: <?= (int) $pagination['total_items'] ?> supplier</small>
        <?= renderPagination($pagination, ['search' => $search]) ?>
    </div>
</div>

<?php
// Modal konfirmasi hapus (memakai ulang partial dari Tahap 4)
if ($isAdmin) {
    $deleteAction = BASE_URL . '/supplier-delete.php';
    $deleteLabel  = 'supplier';
    require __DIR__ . '/../partials/delete-modal.php';
}
?>