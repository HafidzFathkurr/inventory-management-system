<?php

/**
 * views/products/detail.php
 * Tampilan detail satu barang.
 * Variabel dari public/product-detail.php: $product, $isAdmin
 */
$status = stockStatus((int) $product['stock'], (int) $product['min_stock']);
?>
<div class="row">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Detail Barang</span>
                <span class="badge bg-<?= e($status['class']) ?>"><?= e($status['label']) ?></span>
            </div>
            <div class="card-body">
                <h2 class="h4 mb-1"><?= e($product['name']) ?></h2>
                <p class="text-muted mb-4"><code><?= e($product['code']) ?></code></p>

                <dl class="row mb-0">
                    <dt class="col-sm-4">Kategori</dt>
                    <dd class="col-sm-8"><?= e($product['category_name']) ?></dd>

                    <dt class="col-sm-4">Satuan</dt>
                    <dd class="col-sm-8"><?= e($product['unit']) ?></dd>

                    <dt class="col-sm-4">Harga</dt>
                    <dd class="col-sm-8"><?= e(formatRupiah($product['price'])) ?></dd>

                    <dt class="col-sm-4">Stok saat ini</dt>
                    <dd class="col-sm-8"><?= (int) $product['stock'] ?> <?= e($product['unit']) ?></dd>

                    <dt class="col-sm-4">Stok minimum</dt>
                    <dd class="col-sm-8"><?= (int) $product['min_stock'] ?> <?= e($product['unit']) ?></dd>

                    <dt class="col-sm-4">Supplier</dt>
                    <dd class="col-sm-8">
                        <?php if ($product['supplier_name'] === null): ?>
                            <span class="text-muted">Tidak ada supplier</span>
                        <?php else: ?>
                            <div class="fw-semibold"><?= e($product['supplier_name']) ?></div>
                            <?php if ($product['supplier_contact']): ?>
                                <div><i class="bi bi-person text-muted"></i> <?= e($product['supplier_contact']) ?></div>
                            <?php endif; ?>
                            <?php if ($product['supplier_phone']): ?>
                                <div><i class="bi bi-telephone text-muted"></i> <?= e($product['supplier_phone']) ?></div>
                            <?php endif; ?>
                            <?php if ($product['supplier_email']): ?>
                                <div><i class="bi bi-envelope text-muted"></i> <?= e($product['supplier_email']) ?></div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8 text-break"><?= e($product['description'] ?? '-') ?></dd>

                    <dt class="col-sm-4">Dibuat</dt>
                    <dd class="col-sm-8"><?= e(date('d M Y, H:i', strtotime($product['created_at']))) ?></dd>

                    <dt class="col-sm-4">Terakhir diubah</dt>
                    <dd class="col-sm-8"><?= e(date('d M Y, H:i', strtotime($product['updated_at']))) ?></dd>
                </dl>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="<?= BASE_URL ?>/products.php" class="btn btn-light">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <?php if ($isAdmin): ?>
                    <a href="<?= BASE_URL ?>/product-form.php?id=<?= (int) $product['id'] ?>" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>