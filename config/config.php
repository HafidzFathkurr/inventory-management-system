<?php

/**
 * config/config.php
 * Pengaturan umum aplikasi. Nilai di sini dipakai di banyak file.
 */

// Nama aplikasi (akan tampil di judul halaman)
define('APP_NAME', 'Inventory Management System');

// Alamat dasar aplikasi di XAMPP.
// Jika nama folder proyek berbeda, sesuaikan bagian ini.
define('BASE_URL', 'http://localhost:8080/inventory-management-system/public');

// Zona waktu: WIB (Surakarta)
date_default_timezone_set('Asia/Jakarta');

// Tampilkan semua error saat belajar/pengembangan.
// CATATAN: saat dipublikasikan ke server asli, ubah menjadi 0.
ini_set('display_errors', '1');
error_reporting(E_ALL);
