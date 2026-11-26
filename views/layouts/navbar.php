<?php

/**
 * views/layouts/navbar.php
 * Bar di bagian atas: tombol menu (HP) + info pengguna.
 *
 * SEMENTARA: nama dan role masih ditulis manual.
 * Di Tahap 3 akan diganti dengan data dari session login.
 */
$currentUserName = 'Administrator';
$currentUserRole = 'Admin';
?>
<nav class="topbar d-flex align-items-center justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center gap-3">
        <!-- Tombol ini hanya tampil di layar kecil -->
        <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Buka menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h1 class="h5 mb-0"><?= e($pageTitle ?? '') ?></h1>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="text-end d-none d-sm-block lh-sm">
            <div class="fw-semibold"><?= e($currentUserName) ?></div>
            <small class="text-muted"><?= e($currentUserRole) ?></small>
        </div>
        <div class="avatar"><?= e(strtoupper(substr($currentUserName, 0, 1))) ?></div>
    </div>
</nav>