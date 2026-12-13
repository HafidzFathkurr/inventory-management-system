<?php

/**
 * public/suppliers.php
 * Halaman daftar supplier. Boleh dilihat admin dan petugas.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/SupplierController.php';

requireLogin();

$controller = new SupplierController(getConnection());
$data       = $controller->index($_GET);

$search     = $data['search'];
$pagination = $data['pagination'];
$suppliers  = $data['suppliers'];
$isAdmin    = currentUser()['role'] === 'admin';

$pageTitle   = 'Supplier';
$activeMenu  = 'suppliers';
$pageScripts = ['js/confirm-delete.js'];

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/suppliers/index.php';
require __DIR__ . '/../views/layouts/footer.php';
