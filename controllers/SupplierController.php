<?php

/**
 * controllers/SupplierController.php
 * Mengatur alur CRUD supplier: validasi input lalu memanggil model.
 */
require_once __DIR__ . '/../models/Supplier.php';

class SupplierController
{
    private const PER_PAGE = 10;

    private Supplier $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Supplier($pdo);
    }

    /** Menyiapkan data halaman daftar (pencarian + pagination). */
    public function index(array $query): array
    {
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';
        $page   = (int) ($query['page'] ?? 1);

        $total      = $this->model->count($search);
        $pagination = paginate($total, self::PER_PAGE, $page);
        $suppliers  = $this->model->getPaginated($search, $pagination['per_page'], $pagination['offset']);

        return [
            'search'     => $search,
            'pagination' => $pagination,
            'suppliers'  => $suppliers,
        ];
    }

    /** Mengambil satu supplier (untuk halaman edit). */
    public function find(int $id): ?array
    {
        return $this->model->find($id);
    }

    /** Mengambil satu isian form sebagai teks yang sudah di-trim. */
    private function field(array $input, string $key): string
    {
        return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }

    /**
     * Menyimpan supplier baru ($id = null) atau mengubah supplier ($id berisi).
     * Berhasil -> redirect. Gagal -> mengembalikan error dan isian lama.
     */
    public function save(array $input, ?int $id): array
    {
        $old = [
            'name'           => $this->field($input, 'name'),
            'contact_person' => $this->field($input, 'contact_person'),
            'phone'          => $this->field($input, 'phone'),
            'email'          => $this->field($input, 'email'),
            'address'        => $this->field($input, 'address'),
        ];
        $errors = [];

        // 1. Periksa token CSRF
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            $errors['general'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman lalu coba lagi.';
            return ['errors' => $errors, 'old' => $old];
        }

        // 2. Validasi di sisi server
        $nameLength = mb_strlen($old['name']);
        if ($old['name'] === '') {
            $errors['name'] = 'Nama supplier wajib diisi.';
        } elseif ($nameLength < 2 || $nameLength > 150) {
            $errors['name'] = 'Nama supplier harus 2 sampai 150 karakter.';
        }

        if (mb_strlen($old['contact_person']) > 100) {
            $errors['contact_person'] = 'Nama kontak maksimal 100 karakter.';
        }

        // Telepon (opsional): hanya angka, spasi, + - ( ), panjang 6-30
        if ($old['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{6,30}$/', $old['phone'])) {
            $errors['phone'] = 'Nomor telepon tidak valid (hanya angka, spasi, +, -, dan tanda kurung; 6-30 karakter).';
        }

        // Email (opsional): harus berformat email yang benar
        if ($old['email'] !== '') {
            if (mb_strlen($old['email']) > 100) {
                $errors['email'] = 'Email maksimal 100 karakter.';
            } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Format email tidak valid.';
            }
        }

        if (mb_strlen($old['address']) > 500) {
            $errors['address'] = 'Alamat maksimal 500 karakter.';
        }

        if (!empty($errors)) {
            return ['errors' => $errors, 'old' => $old];
        }

        // 3. Simpan ke database
        if ($id === null) {
            $this->model->create($old);
            setFlash('success', 'Supplier "' . $old['name'] . '" berhasil ditambahkan.');
        } else {
            $this->model->update($id, $old);
            setFlash('success', 'Supplier "' . $old['name'] . '" berhasil diperbarui.');
        }

        redirect('/suppliers.php');
    }

    /** Menghapus supplier. Barang terkait tetap ada, supplier-nya menjadi kosong. */
    public function delete(array $input): void
    {
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            setFlash('danger', 'Sesi formulir tidak valid. Silakan coba lagi.');
            redirect('/suppliers.php');
        }

        $id       = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        $supplier = $id ? $this->model->find($id) : null;

        if ($supplier === null) {
            setFlash('danger', 'Supplier tidak ditemukan.');
            redirect('/suppliers.php');
        }

        // Hitung barang terdampak SEBELUM dihapus (untuk pesan informasi)
        $affected = $this->model->countProducts($id);

        try {
            $this->model->delete($id);
            $message = 'Supplier "' . $supplier['name'] . '" berhasil dihapus.';
            if ($affected > 0) {
                $message .= ' ' . $affected . ' barang yang memakai supplier ini kini tanpa supplier.';
            }
            setFlash('success', $message);
        } catch (PDOException $e) {
            setFlash('danger', 'Supplier tidak dapat dihapus karena masih berelasi dengan data lain.');
        }

        redirect('/suppliers.php');
    }
}
