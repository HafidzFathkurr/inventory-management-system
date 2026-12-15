<?php

/**
 * public/product-delete.php
 * Memproses penghapusan barang. Hanya admin, hanya lewat POST.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/ProductController.php';

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/products.php');
}

$controller = new ProductController(getConnection());
$controller->delete($_POST);
