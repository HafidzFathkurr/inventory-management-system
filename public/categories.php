<?php

/**
 * public/categories.php
 * Halaman daftar kategori. Boleh dilihat admin dan petugas.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

requireLogin();

$controller = new CategoryController(getConnection());
$data       = $controller->index($_GET);

$search     = $data['search'];
$pagination = $data['pagination'];
$categories = $data['categories'];
$isAdmin    = currentUser()['role'] === 'admin';

$pageTitle    = 'Kategori Barang';
$activeMenu   = 'categories';
$pageScripts  = ['js/confirm-delete.js'];

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/categories/index.php';
require __DIR__ . '/../views/layouts/footer.php';
