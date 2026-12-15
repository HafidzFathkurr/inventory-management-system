<?php

/**
 * public/products.php
 * Halaman daftar barang. Boleh dilihat admin dan petugas.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/ProductController.php';

requireLogin();

$controller = new ProductController(getConnection());
$data       = $controller->index($_GET);

$search          = $data['search'];
$categoryId      = $data['categoryId'];
$pagination      = $data['pagination'];
$products        = $data['products'];
$categoryOptions = $data['categoryOptions'];
$isAdmin         = currentUser()['role'] === 'admin';

$pageTitle   = 'Data Barang';
$activeMenu  = 'products';
$pageScripts = ['js/confirm-delete.js'];

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/products/index.php';
require __DIR__ . '/../views/layouts/footer.php';
