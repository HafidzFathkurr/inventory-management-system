<?php

/**
 * public/test-koneksi.php
 * Halaman sementara untuk menguji koneksi database.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Daftar tabel yang seharusnya ada
$expectedTables = ['users', 'categories', 'suppliers', 'products', 'stock_transactions'];

// Ambil daftar tabel yang benar-benar ada di database
$existing = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

// Jumlah akun di tabel users
$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tes Koneksi - <?= htmlspecialchars(APP_NAME) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
        }

        .ok {
            color: #198754;
        }

        .bad {
            color: #dc3545;
        }
    </style>
</head>

<body>
    <h2>Tes Koneksi Database</h2>
    <p class="ok">✔ Koneksi ke database <b><?= htmlspecialchars(DB_NAME) ?></b> berhasil.</p>

    <h3>Pengecekan Tabel</h3>
    <ul>
        <?php foreach ($expectedTables as $table): ?>
            <?php $found = in_array($table, $existing, true); ?>
            <li class="<?= $found ? 'ok' : 'bad' ?>">
                <?= $found ? '✔' : '✘' ?> <?= htmlspecialchars($table) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <p>Jumlah akun di tabel users: <b><?= (int) $totalUsers ?></b> (seharusnya 2)</p>
</body>

</html>