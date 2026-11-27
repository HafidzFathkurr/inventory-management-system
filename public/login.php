<?php

/**
 * public/login.php
 * Menghubungkan controller dan view untuk halaman login.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/AuthController.php';

// Jika sudah login, tidak perlu melihat form login lagi
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/dashboard.php');
    exit;
}

$error       = '';
$oldUsername = '';
$loggedOut   = isset($_GET['logout']); // true jika datang dari logout

// Form dikirim lewat metode POST -> proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller  = new AuthController(getConnection());
    $result      = $controller->login($_POST);
    $error       = $result['error'];
    $oldUsername = $result['username'];
    $loggedOut   = false;
}

require __DIR__ . '/../views/auth/login.php';
