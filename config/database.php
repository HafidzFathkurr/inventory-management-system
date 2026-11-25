<?php

/**
 * config/database.php
 * Membuat koneksi ke database memakai PDO.
 * Dipanggil dengan: $pdo = getConnection();
 */

// Pengaturan koneksi (default XAMPP: user "root", password kosong)
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventory_management');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Mengembalikan objek PDO. Koneksi hanya dibuat sekali
 * (variabel "static" mengingat nilainya antar pemanggilan).
 */
function getConnection(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        // DSN = alamat + nama database + jenis karakter
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        $options = [
            // Jika ada error SQL, lempar exception (lebih mudah dilacak)
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Hasil query berupa array dengan nama kolom: $row['name']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Pakai prepared statement asli dari MySQL (lebih aman)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Jangan tampilkan detail error ke pengguna di aplikasi nyata
            die('Koneksi database gagal. Pesan: ' . $e->getMessage());
        }
    }

    return $pdo;
}
