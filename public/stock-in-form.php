<?php

/**
 * public/stock-in-form.php
 * Halaman form pencatatan barang masuk. Boleh dipakai admin dan petugas.
 * Opsional: ?product_id=... untuk memilih barang secara otomatis.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/StockInController.php';

requireLogin();

$controller = new StockInController(getConnection());

// Nilai awal form (tanggal default = hari ini)
$old = [
    'product_id'       => isset($_GET['product_id']) && is_string($_GET['product_id']) ? $_GET['product_id'] : '',
    'quantity'         => '',
    'transaction_date' => date('Y-m-d'),
    'note'             => '',
];
$errors = [];

// Form dikirim -> proses simpan (jika berhasil, otomatis redirect)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->save($_POST);
    $errors = $result['errors'];
    $old    = $result['old'];
}

// Data dropdown dibaca SETELAH proses simpan, agar stok yang tampil selalu terbaru
$productOptions = $controller->productOptions();

$pageTitle   = 'Catat Barang Masuk';
$activeMenu  = 'stock_in';
$pageScripts = ['js/stock-form.js'];

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/stock-in/form.php';
require __DIR__ . '/../views/layouts/footer.php';
