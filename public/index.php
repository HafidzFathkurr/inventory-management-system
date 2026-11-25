<?php

/**
 * public/index.php
 * Halaman awal sementara. Akan diganti oleh dashboard di Tahap 2-3.
 */
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars(APP_NAME) ?></title>
</head>

<body>
    <h1><?= htmlspecialchars(APP_NAME) ?></h1>
    <p>Tahap 1 selesai disiapkan. Silakan buka <a href="test-koneksi.php">halaman tes koneksi</a>.</p>
</body>

</html>