<?php

/**
 * public/category-delete.php
 * Memproses penghapusan kategori. Hanya admin, hanya lewat POST.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/categories.php');
}

$controller = new CategoryController(getConnection());
$controller->delete($_POST);
