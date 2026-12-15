<?php

/**
 * public/product-detail.php
 * Halaman detail barang (?id=...). Boleh dilihat admin dan petugas.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/ProductController.php';

requireLogin();

$controller = new ProductController(getConnection());

$id      = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$product = $id ? $controller->find($id) : null;

if ($product === null) {
    setFlash('danger', 'Barang tidak ditemukan.');
    redirect('/products.php');
}

$isAdmin = currentUser()['role'] === 'admin';

$pageTitle  = 'Detail Barang';
$activeMenu = 'products';

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/products/detail.php';
require __DIR__ . '/../views/layouts/footer.php';
