<?php

/**
 * public/stock-in.php
 * Halaman daftar barang masuk. Boleh dilihat admin dan petugas.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/StockInController.php';

requireLogin();

$controller = new StockInController(getConnection());
$data       = $controller->index($_GET);

$search       = $data['search'];
$pagination   = $data['pagination'];
$transactions = $data['transactions'];

$pageTitle  = 'Barang Masuk';
$activeMenu = 'stock_in';

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/stock-in/index.php';
require __DIR__ . '/../views/layouts/footer.php';
