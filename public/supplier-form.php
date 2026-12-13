<?php

/**
 * public/supplier-form.php
 * Halaman tambah (tanpa ?id) dan edit (dengan ?id=...). Hanya admin.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/SupplierController.php';

requireRole(['admin']);

$controller = new SupplierController(getConnection());

// Tentukan mode: tambah atau edit
$id = null;
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    $supplier = $id ? $controller->find($id) : null;

    if ($supplier === null) {
        setFlash('danger', 'Supplier tidak ditemukan.');
        redirect('/suppliers.php');
    }

    // Isi form dengan data lama (NULL diubah menjadi teks kosong)
    $old = [
        'name'           => $supplier['name'],
        'contact_person' => $supplier['contact_person'] ?? '',
        'phone'          => $supplier['phone'] ?? '',
        'email'          => $supplier['email'] ?? '',
        'address'        => $supplier['address'] ?? '',
    ];
} else {
    $old = ['name' => '', 'contact_person' => '', 'phone' => '', 'email' => '', 'address' => ''];
}

$errors = [];

// Form dikirim -> proses simpan (jika berhasil, otomatis redirect)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->save($_POST, $id);
    $errors = $result['errors'];
    $old    = $result['old'];
}

$pageTitle  = $id === null ? 'Tambah Supplier' : 'Edit Supplier';
$activeMenu = 'suppliers';

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/suppliers/form.php';
require __DIR__ . '/../views/layouts/footer.php';
