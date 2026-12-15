<?php

/**
 * views/stock-in/index.php
 * Tampilan daftar barang masuk.
 * Variabel dari public/stock-in.php: $search, $pagination, $transactions
 */
?>
<div class="card">
    <div class="card-header d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <span>Riwayat Barang Masuk</span>

        <div class="d-flex gap-2">
            <form method="get" class="d-flex gap-2">
                <input type="search" name="search" class="form-control form-control-sm"
                    placeholder="Cari nama atau kode barang..." value="<?= e($search) ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <a href="<?= BASE_URL ?>/stock-in-form.php" class="btn btn-sm btn-primary text-nowrap">
                <i class="bi bi-plus-lg"></i> Catat Barang Masuk
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-nowrap">Stok (sebelum &rarr; sesudah)</th>
                    <th>Dicatat Oleh</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <?= $search !== '' ? 'Transaksi tidak ditemukan.' : 'Belum ada barang masuk.' ?>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($transactions as $index => $trx): ?>
                    <tr>
                        <td><?= $pagination['offset'] + $index + 1 ?></td>
                        <td class="text-nowrap"><?= e(date('d M Y', strtotime($trx['transaction_date']))) ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($trx['product_name']) ?></div>
                            <small class="text-muted"><code><?= e($trx['code']) ?></code></small>
                        </td>
                        <td class="text-end text-nowrap">
                            <span class="badge bg-success">+<?= (int) $trx['quantity'] ?></span>
                            <small class="text-muted"><?= e($trx['unit']) ?></small>
                        </td>
                        <td class="text-nowrap">
                            <?= (int) $trx['stock_before'] ?> &rarr; <strong><?= (int) $trx['stock_after'] ?></strong>
                        </td>
                        <td><?= e($trx['user_name']) ?></td>
                        <td class="text-break"><?= e($trx['note'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white d-flex flex-column flex-sm-row gap-2 justify-content-between align-items-sm-center">
        <small class="text-muted">Total: <?= (int) $pagination['total_items'] ?> transaksi</small>
        <?= renderPagination($pagination, ['search' => $search]) ?>
    </div>
</div>