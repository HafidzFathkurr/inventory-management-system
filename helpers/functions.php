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

/**
 * Mengubah angka menjadi format rupiah, contoh: 15000 -> "Rp 15.000".
 * Angka desimal hanya ditampilkan jika memang ada (misal Rp 1.500,50).
 */
function formatRupiah($amount): string
{
    $amount   = (float) $amount;
    $decimals = ($amount == floor($amount)) ? 0 : 2;
    return 'Rp ' . number_format($amount, $decimals, ',', '.');
}

/**
 * Menentukan status stok barang.
 * Mengembalikan label dan warna badge Bootstrap.
 *   stok 0                  -> Habis   (merah)
 *   stok <= stok minimum    -> Menipis (kuning)
 *   selain itu              -> Aman    (hijau)
 */
function stockStatus(int $stock, int $minStock): array
{
    if ($stock === 0) {
        return ['label' => 'Habis', 'class' => 'danger'];
    }
    if ($stock <= $minStock) {
        return ['label' => 'Menipis', 'class' => 'warning'];
    }
    return ['label' => 'Aman', 'class' => 'success'];
}
