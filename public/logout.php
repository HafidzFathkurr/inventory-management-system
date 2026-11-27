<?php

/**
 * public/logout.php
 * Logout hanya diterima lewat POST + token CSRF,
 * supaya tidak bisa dipicu sembarangan lewat link/gambar dari situs lain.
 */
require_once __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? null)) {
    logoutUser();
    header('Location: ' . BASE_URL . '/login.php?logout=1');
    exit;
}

// Jika dibuka langsung lewat alamat (GET) atau token salah, kembali ke dashboard
header('Location: ' . BASE_URL . '/dashboard.php');
exit;
