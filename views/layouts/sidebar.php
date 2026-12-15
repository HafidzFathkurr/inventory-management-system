<?php

/**
 * views/layouts/sidebar.php
 * Menu navigasi di sisi kiri.
 * Tanda "#" artinya halaman belum dibuat (akan diisi di tahap berikutnya).
 */
$activeMenu = $activeMenu ?? '';
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-box-seam-fill"></i>
        <span>Inventory<br><small>Management</small></span>
    </div>

    <ul class="nav flex-column sidebar-menu">
        <li class="sidebar-label">Utama</li>
        <li>
            <a class="nav-link <?= isActiveMenu('dashboard', $activeMenu) ?>"
                href="<?= BASE_URL ?>/dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <li class="sidebar-label">Data Master</li>
        <li><a class="nav-link <?= isActiveMenu('products', $activeMenu) ?>" href="<?= BASE_URL ?>/products.php"><i class="bi bi-box"></i> Barang</a></li>
        <li><a class="nav-link <?= isActiveMenu('categories', $activeMenu) ?>" href="<?= BASE_URL ?>/categories.php"><i class="bi bi-tags"></i> Kategori</a></li>
        <li><a class="nav-link <?= isActiveMenu('suppliers', $activeMenu) ?>" href="<?= BASE_URL ?>/suppliers.php"><i class="bi bi-truck"></i> Supplier</a></li>
        <li class="sidebar-label">Transaksi</li>
        <li><a class="nav-link <?= isActiveMenu('stock_in', $activeMenu) ?>" href="<?= BASE_URL ?>/stock-in.php"><i class="bi bi-box-arrow-in-down"></i> Barang Masuk</a></li>
        <li><a class="nav-link <?= isActiveMenu('stock_out', $activeMenu) ?>" href="#"><i class="bi bi-box-arrow-up"></i> Barang Keluar</a></li>
        <li><a class="nav-link <?= isActiveMenu('history', $activeMenu) ?>" href="#"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a></li>

        <li class="sidebar-label">Lainnya</li>
        <li><a class="nav-link <?= isActiveMenu('reports', $activeMenu) ?>" href="#"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a></li>
    </ul>
</aside>