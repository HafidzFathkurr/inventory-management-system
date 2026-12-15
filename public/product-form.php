<?php
/**
 * public/product-form.php
 * Halaman tambah (tanpa ?id) dan edit (dengan ?id=...). Hanya admin.
 */
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../controllers/ProductController.php';

requireRole(['admin']);

$controller = new ProductController(getConnection());

// Tentukan mode: tambah atau edit
$id           = null;
$currentStock = 0;

if (isset($_GET['id'])) {
    $id      = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    $product = $id ? $controller->find($id) : null;

    if ($product === null) {
        setFlash('danger', 'Barang tidak ditemukan.');
        redirect('/products.php');
    }

    $currentStock = (int) $product['stock'];

    // Isi form dengan data lama (NULL diubah menjadi teks kosong)
    $old = [
        'code'        => $product['code'],
        'name'        => $product['name'],
        'category_id' => (string) $product['category_id'],
        'supplier_id' => $product['supplier_id'] !== null ? (string) $product['supplier_id'] : '',
        'unit'        => $product['unit'],
        'price'       => (string) $product['price'],
        'min_stock'   => (string) $product['min_stock'],
        'description' => $product['description'] ?? '',
    ];
} else {
    $old = [
        'code' => '', 'name' => '', 'category_id' => '', 'supplier_id' => '',
        'unit' => 'pcs', 'price' => '', 'min_stock' => '5', 'description' => '',
    ];
}

$errors = [];

// Form dikirim -> proses simpan (jika berhasil, otomatis redirect)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->save($_POST, $id);
    $errors = $result['errors'];
    $old    = $result['old'];
}

// Data untuk dropdown kategori dan supplier
$options         = $controller->formOptions();
$categoryOptions = $options['categoryOptions'];
$supplierOptions = $options['supplierOptions'];

$pageTitle  = $id === null ? 'Tambah Barang' : 'Edit Barang';
$activeMenu = 'products';

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/products/form.php';
require __DIR__ . '/../views/layouts/footer.php';