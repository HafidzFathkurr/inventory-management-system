<?php

/**
 * public/dashboard.php
 * Halaman dashboard. SEMENTARA memakai data contoh (dummy).
 * Di tahap berikutnya data ini diganti dari database.
 */

require_once __DIR__ . '/../config/bootstrap.php';

// Wajib login: jika belum, otomatis dialihkan ke halaman login
requireLogin();

// Pengaturan halaman (dibaca oleh header, navbar, dan sidebar)
$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';

// ---------- Data contoh ----------
$stats = [
    'total_products' => 128,
    'total_stock'    => 3452,
    'stock_in'       => 540,   // bulan ini
    'stock_out'      => 410,   // bulan ini
];

$lowStockProducts = [
    ['code' => 'BRG-004', 'name' => 'Kertas A4 80gr',    'stock' => 3, 'min' => 10],
    ['code' => 'BRG-011', 'name' => 'Tinta Printer Hitam', 'stock' => 2, 'min' => 5],
    ['code' => 'BRG-023', 'name' => 'Baterai AA',        'stock' => 4, 'min' => 12],
];

// Data grafik: 7 hari terakhir
$chartData = [
    'labels'   => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
    'stockIn'  => [40, 65, 30, 80, 55, 20, 35],
    'stockOut' => [25, 40, 45, 50, 60, 15, 22],
];

// Kirim data PHP ke JavaScript sebagai JSON
// JSON_HEX_TAG membuat tanda < > aman di dalam tag <script>
$inlineScript = 'const chartData = ' . json_encode($chartData, JSON_HEX_TAG) . ';';
$pageScripts  = ['js/dashboard.js'];

require __DIR__ . '/../views/layouts/header.php';
?>

<!-- ===== Kartu statistik ===== -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-soft-primary"><i class="bi bi-box"></i></div>
                <div>
                    <div class="text-muted small">Jenis Barang</div>
                    <div class="stat-value"><?= number_format($stats['total_products'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-soft-warning"><i class="bi bi-stack"></i></div>
                <div>
                    <div class="text-muted small">Total Stok</div>
                    <div class="stat-value"><?= number_format($stats['total_stock'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-soft-success"><i class="bi bi-box-arrow-in-down"></i></div>
                <div>
                    <div class="text-muted small">Barang Masuk (bulan ini)</div>
                    <div class="stat-value"><?= number_format($stats['stock_in'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-soft-danger"><i class="bi bi-box-arrow-up"></i></div>
                <div>
                    <div class="text-muted small">Barang Keluar (bulan ini)</div>
                    <div class="stat-value"><?= number_format($stats['stock_out'], 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== Grafik dan stok menipis ===== -->
<div class="row g-3">
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header">Grafik Transaksi 7 Hari Terakhir</div>
            <div class="card-body">
                <div class="chart-box">
                    <canvas id="transactionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Stok Menipis</span>
                <span class="badge bg-danger"><?= count($lowStockProducts) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStockProducts as $item): ?>
                            <tr>
                                <td><?= e($item['code']) ?></td>
                                <td><?= e($item['name']) ?></td>
                                <td class="text-end">
                                    <span class="badge bg-soft-danger">
                                        <?= (int) $item['stock'] ?> / min <?= (int) $item['min'] ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>