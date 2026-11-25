<?php

/**
 * database/seed.php
 * Mengisi data awal (akun demo). Aman dijalankan berulang kali:
 * jika username sudah ada, data tidak ditambahkan lagi.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Akun demo (HANYA untuk belajar/demo, bukan password pribadi)
$demoUsers = [
    ['Administrator', 'admin',   'admin123',   'admin'],
    ['Petugas Gudang', 'petugas', 'petugas123', 'petugas'],
];

echo '<pre>';

foreach ($demoUsers as [$name, $username, $plainPassword, $role]) {
    // Cek dulu apakah username sudah ada
    // Tanda ? adalah placeholder: nilainya dikirim terpisah dari query (aman)
    $check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $check->execute([$username]);

    if ($check->fetchColumn() > 0) {
        echo "Dilewati  : {$username} (sudah ada)\n";
        continue;
    }

    // Ubah password menjadi hash sebelum disimpan
    $hash = password_hash($plainPassword, PASSWORD_DEFAULT);

    $insert = $pdo->prepare(
        'INSERT INTO users (name, username, password, role) VALUES (?, ?, ?, ?)'
    );
    $insert->execute([$name, $username, $hash, $role]);

    echo "Ditambahkan: {$username} ({$role})\n";
}

echo "Seeding selesai.\n";
echo '</pre>';
