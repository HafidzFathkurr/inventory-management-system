<?php

/**
 * public/category-form.php
 * Halaman tambah (tanpa ?id) dan edit (dengan ?id=...). Hanya admin.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/CategoryController.php';

requireRole(['admin']);

$controller = new CategoryController(getConnection());

// Tentukan mode: tambah atau edit
$id = null;
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    $category = $id ? $controller->find($id) : null;

    if ($category === null) {
        setFlash('danger', 'Kategori tidak ditemukan.');
        redirect('/categories.php');
    }
    $old = ['name' => $category['name'], 'description' => $category['description'] ?? ''];
} else {
    $old = ['name' => '', 'description' => ''];
}

$errors = [];

// Form dikirim -> proses simpan (jika berhasil, otomatis redirect)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->save($_POST, $id);
    $errors = $result['errors'];
    $old    = $result['old'];
}

$pageTitle  = $id === null ? 'Tambah Kategori' : 'Edit Kategori';
$activeMenu = 'categories';

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/categories/form.php';
require __DIR__ . '/../views/layouts/footer.php';
