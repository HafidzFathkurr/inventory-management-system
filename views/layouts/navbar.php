<?php

/**
 * views/layouts/navbar.php
 * Bar atas: tombol menu (HP) + info pengguna + tombol logout.
 * Data pengguna sekarang diambil dari session login.
 */
$user            = currentUser();
$currentUserName = $user['name'] ?? 'Tamu';
$currentUserRole = ucfirst($user['role'] ?? '');
?>
<nav class="topbar d-flex align-items-center justify-content-between px-3 px-md-4">
    <div class="d-flex align-items-center gap-3">
        <!-- Tombol ini hanya tampil di layar kecil -->
        <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Buka menu">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h1 class="h5 mb-0"><?= e($pageTitle ?? '') ?></h1>
    </div>

    <!-- Menu pengguna (dropdown Bootstrap) -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center gap-3 text-decoration-none text-dark"
            data-bs-toggle="dropdown" aria-expanded="false">
            <div class="text-end d-none d-sm-block lh-sm">
                <div class="fw-semibold"><?= e($currentUserName) ?></div>
                <small class="text-muted"><?= e($currentUserRole) ?></small>
            </div>
            <div class="avatar"><?= e(strtoupper(substr($currentUserName, 0, 1))) ?></div>
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li class="px-3 py-2 d-sm-none">
                <div class="fw-semibold"><?= e($currentUserName) ?></div>
                <small class="text-muted"><?= e($currentUserRole) ?></small>
            </li>
            <li>
                <!-- Logout memakai form POST + token CSRF -->
                <form method="post" action="<?= BASE_URL ?>/logout.php" class="m-0">
                    <?= csrfField() ?>
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>