<?php

/**
 * public/supplier-delete.php
 * Memproses penghapusan supplier. Hanya admin, hanya lewat POST.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/SupplierController.php';

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/suppliers.php');
}

$controller = new SupplierController(getConnection());
$controller->delete($_POST);
