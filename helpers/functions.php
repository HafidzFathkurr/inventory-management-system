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