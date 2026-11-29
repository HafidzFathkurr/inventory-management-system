<?php

/**
 * helpers/functions.php
 * Kumpulan fungsi bantu yang dipakai di banyak halaman.
 */

/**
 * Escape output agar aman dari XSS.
 * Pakai setiap kali menampilkan data dinamis: <?= e($nama) ?>
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Menentukan apakah menu sedang aktif.
 * Mengembalikan kata "active" (class CSS) jika cocok.
 */
function isActiveMenu(string $menuKey, string $currentMenu): string
{
    return $menuKey === $currentMenu ? 'active' : '';
}

/**
 * Mengalihkan ke halaman lain di dalam aplikasi, lalu menghentikan script.
 * Contoh: redirect('/categories.php');
 */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/**
 * Menyimpan flash message (pesan sekali tampil) ke session.
 * $type: 'success' (hijau) atau 'danger' (merah).
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Mengambil flash message lalu menghapusnya dari session,
 * sehingga pesan hanya tampil satu kali.
 */
function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
