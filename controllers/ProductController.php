<?php

/**
 * controllers/ProductController.php
 * Mengatur alur CRUD barang: validasi input lalu memanggil model.
 */
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private const PER_PAGE = 10;

    // Whitelist satuan: hanya nilai ini yang diterima
    public const UNITS = [
        'pcs',
        'unit',
        'set',
        'box',
        'pack',
        'lusin',
        'roll',
        'lembar',
        'botol',
        'kg',
        'gram',
        'liter',
        'meter',
    ];

    private Product $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Product($pdo);
    }

    /** Menyiapkan data halaman daftar (pencarian, filter kategori, pagination). */
    public function index(array $query): array
    {
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';

        // Id kategori filter; nilai tidak valid dianggap 0 (semua kategori)
        $categoryId = filter_var(
            $query['category'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['default' => 0, 'min_range' => 0]]
        );
        $page = (int) ($query['page'] ?? 1);

        $total      = $this->model->count($search, $categoryId);
        $pagination = paginate($total, self::PER_PAGE, $page);
        $products   = $this->model->getPaginated($search, $categoryId, $pagination['per_page'], $pagination['offset']);

        return [
            'search'          => $search,
            'categoryId'      => $categoryId,
            'pagination'      => $pagination,
            'products'        => $products,
            'categoryOptions' => $this->model->getCategoryOptions(),
        ];
    }

    /** Mengambil satu barang (untuk detail dan edit). */
    public function find(int $id): ?array
    {
        return $this->model->find($id);
    }

    /** Data dropdown untuk form. */
    public function formOptions(): array
    {
        return [
            'categoryOptions' => $this->model->getCategoryOptions(),
            'supplierOptions' => $this->model->getSupplierOptions(),
        ];
    }

    /** Mengambil satu isian form sebagai teks yang sudah di-trim. */
    private function field(array $input, string $key): string
    {
        return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }

    /**
     * Menyimpan barang baru ($id = null) atau mengubah barang ($id berisi).
     * Berhasil -> redirect. Gagal -> mengembalikan error dan isian lama.
     */
    public function save(array $input, ?int $id): array
    {
        $old = [
            'code'        => strtoupper($this->field($input, 'code')), // kode selalu huruf besar
            'name'        => $this->field($input, 'name'),
            'category_id' => $this->field($input, 'category_id'),
            'supplier_id' => $this->field($input, 'supplier_id'),
            'unit'        => $this->field($input, 'unit'),
            'price'       => $this->field($input, 'price'),
            'min_stock'   => $this->field($input, 'min_stock'),
            'description' => $this->field($input, 'description'),
        ];
        $errors = [];

        // 1. Periksa token CSRF
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            $errors['general'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman lalu coba lagi.';
            return ['errors' => $errors, 'old' => $old];
        }

        // 2. Validasi di sisi server

        // Kode barang: huruf, angka, titik, garis bawah, strip; 2-50 karakter; unik
        if ($old['code'] === '') {
            $errors['code'] = 'Kode barang wajib diisi.';
        } elseif (!preg_match('/^[A-Z0-9._-]{2,50}$/', $old['code'])) {
            $errors['code'] = 'Kode hanya boleh huruf, angka, titik, garis bawah, atau strip (2-50 karakter).';
        } elseif ($this->model->codeExists($old['code'], $id)) {
            $errors['code'] = 'Kode barang sudah dipakai.';
        }

        // Nama barang
        $nameLength = mb_strlen($old['name']);
        if ($old['name'] === '') {
            $errors['name'] = 'Nama barang wajib diisi.';
        } elseif ($nameLength < 2 || $nameLength > 150) {
            $errors['name'] = 'Nama barang harus 2 sampai 150 karakter.';
        }

        // Kategori: wajib, dan harus benar-benar ada di database
        $categoryId = filter_var($old['category_id'], FILTER_VALIDATE_INT);
        if ($old['category_id'] === '') {
            $errors['category_id'] = 'Kategori wajib dipilih.';
        } elseif ($categoryId === false || !$this->model->categoryExists($categoryId)) {
            $errors['category_id'] = 'Kategori tidak valid.';
        }

        // Supplier: opsional, tetapi jika diisi harus ada di database
        $supplierId = null;
        if ($old['supplier_id'] !== '') {
            $supplierId = filter_var($old['supplier_id'], FILTER_VALIDATE_INT);
            if ($supplierId === false || !$this->model->supplierExists($supplierId)) {
                $errors['supplier_id'] = 'Supplier tidak valid.';
            }
        }

        // Satuan: harus termasuk whitelist
        if (!in_array($old['unit'], self::UNITS, true)) {
            $errors['unit'] = 'Satuan tidak valid.';
        }

        // Harga: angka >= 0, maksimal 10 digit, desimal pakai titik (maks 2 angka)
        if ($old['price'] === '') {
            $errors['price'] = 'Harga wajib diisi.';
        } elseif (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $old['price'])) {
            $errors['price'] = 'Harga harus berupa angka 0 atau lebih (desimal memakai titik).';
        }

        // Stok minimum: bilangan bulat 0 - 1.000.000
        $minStock = filter_var(
            $old['min_stock'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 1000000]]
        );
        if ($minStock === false) {
            $errors['min_stock'] = 'Stok minimum harus bilangan bulat 0 sampai 1.000.000.';
        }

        if (mb_strlen($old['description']) > 1000) {
            $errors['description'] = 'Deskripsi maksimal 1000 karakter.';
        }

        if (!empty($errors)) {
            return ['errors' => $errors, 'old' => $old];
        }

        // 3. Siapkan data bersih lalu simpan
        $data = [
            'code'        => $old['code'],
            'name'        => $old['name'],
            'category_id' => $categoryId,
            'supplier_id' => $supplierId,
            'unit'        => $old['unit'],
            'price'       => $old['price'],
            'min_stock'   => $minStock,
            'description' => $old['description'],
        ];

        try {
            if ($id === null) {
                $this->model->create($data);
                setFlash('success', 'Barang "' . $data['name'] . '" berhasil ditambahkan. Stok awal 0, tambahkan stok lewat menu Barang Masuk.');
            } else {
                $this->model->update($id, $data);
                setFlash('success', 'Barang "' . $data['name'] . '" berhasil diperbarui.');
            }
        } catch (PDOException $e) {
            // Kode 23000 = pelanggaran aturan unik (kode kembar yang lolos pengecekan)
            if ($e->getCode() === '23000') {
                $errors['code'] = 'Kode barang sudah dipakai.';
                return ['errors' => $errors, 'old' => $old];
            }
            throw $e;
        }

        redirect('/products.php');
    }

    /** Menghapus barang (hanya jika belum punya riwayat transaksi). */
    public function delete(array $input): void
    {
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            setFlash('danger', 'Sesi formulir tidak valid. Silakan coba lagi.');
            redirect('/products.php');
        }

        $id      = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        $product = $id ? $this->model->find($id) : null;

        if ($product === null) {
            setFlash('danger', 'Barang tidak ditemukan.');
            redirect('/products.php');
        }

        // Barang yang sudah punya riwayat tidak boleh dihapus
        $transactions = $this->model->countTransactions($id);
        if ($transactions > 0) {
            setFlash('danger', 'Barang "' . $product['name'] . '" tidak bisa dihapus karena sudah memiliki ' . $transactions . ' riwayat transaksi.');
            redirect('/products.php');
        }

        try {
            $this->model->delete($id);
            setFlash('success', 'Barang "' . $product['name'] . '" berhasil dihapus.');
        } catch (PDOException $e) {
            setFlash('danger', 'Barang tidak dapat dihapus karena masih berelasi dengan data lain.');
        }

        redirect('/products.php');
    }
}
