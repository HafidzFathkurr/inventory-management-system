<?php

/**
 * views/layouts/header.php
 * Bagian atas semua halaman. Halaman yang memanggilnya harus
 * mengisi dulu variabel:
 *   $pageTitle  -> judul halaman
 *   $activeMenu -> kunci menu yang aktif (lihat sidebar.php)
 */
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Halaman') ?> - <?= e(APP_NAME) ?></title>

    <!-- Bootstrap 5 dan Bootstrap Icons (via CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS kustom kita -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>

<body>

    <?php require __DIR__ . '/sidebar.php'; ?>

    <!-- Lapisan gelap saat sidebar terbuka di HP/tablet -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Area konten utama -->
    <div class="main-content">
        <?php require __DIR__ . '/navbar.php'; ?>

        <main class="p-3 p-md-4">

            <?php
            // Tampilkan flash message (jika ada) dari aksi sebelumnya
            $flash = getFlash();
            if ($flash !== null):
            ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>