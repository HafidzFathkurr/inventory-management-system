<?php

/**
 * controllers/CategoryController.php
 * Mengatur alur CRUD kategori: validasi input lalu memanggil model.
 */
require_once __DIR__ . '/../models/Category.php';

class CategoryController
{
    private const PER_PAGE = 10; // jumlah data per halaman

    private Category $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Category($pdo);
    }

    /** Menyiapkan data untuk halaman daftar (pencarian + pagination). */
    public function index(array $query): array
    {
        $search = is_string($query['search'] ?? null) ? trim($query['search']) : '';
        $page   = (int) ($query['page'] ?? 1);

        $total      = $this->model->count($search);
        $pagination = paginate($total, self::PER_PAGE, $page);
        $categories = $this->model->getPaginated($search, $pagination['per_page'], $pagination['offset']);

        return [
            'search'     => $search,
            'pagination' => $pagination,
            'categories' => $categories,
        ];
    }

    /** Mengambil satu kategori (untuk halaman edit). */
    public function find(int $id): ?array
    {
        return $this->model->find($id);
    }

    /**
     * Menyimpan kategori baru ($id = null) atau mengubah kategori ($id berisi).
     * Berhasil -> redirect. Gagal -> mengembalikan daftar error dan isian lama.
     */
    public function save(array $input, ?int $id): array
    {
        $name        = is_string($input['name'] ?? null) ? trim($input['name']) : '';
        $description = is_string($input['description'] ?? null) ? trim($input['description']) : '';

        $old    = ['name' => $name, 'description' => $description];
        $errors = [];

        // 1. Periksa token CSRF
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            $errors['general'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman lalu coba lagi.';
            return ['errors' => $errors, 'old' => $old];
        }

        // 2. Validasi
        if ($name === '') {
            $errors['name'] = 'Nama kategori wajib diisi.';
        } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors['name'] = 'Nama kategori harus 2 sampai 100 karakter.';
        } elseif ($this->model->nameExists($name, $id)) {
            $errors['name'] = 'Nama kategori sudah dipakai.';
        }

        if (mb_strlen($description) > 500) {
            $errors['description'] = 'Deskripsi maksimal 500 karakter.';
        }

        if (!empty($errors)) {
            return ['errors' => $errors, 'old' => $old];
        }

        // 3. Simpan ke database
        try {
            if ($id === null) {
                $this->model->create($name, $description);
                setFlash('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
            } else {
                $this->model->update($id, $name, $description);
                setFlash('success', 'Kategori "' . $name . '" berhasil diperbarui.');
            }
        } catch (PDOException $e) {
            // Kode 23000 = pelanggaran aturan unik (nama kembar yang lolos pengecekan)
            if ($e->getCode() === '23000') {
                $errors['name'] = 'Nama kategori sudah dipakai.';
                return ['errors' => $errors, 'old' => $old];
            }
            throw $e;
        }

        redirect('/categories.php');
    }

    /** Menghapus kategori (hanya jika belum dipakai barang). */
    public function delete(array $input): void
    {
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            setFlash('danger', 'Sesi formulir tidak valid. Silakan coba lagi.');
            redirect('/categories.php');
        }

        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        $category = $id ? $this->model->find($id) : null;

        if ($category === null) {
            setFlash('danger', 'Kategori tidak ditemukan.');
            redirect('/categories.php');
        }

        // Cegah hapus jika masih dipakai barang
        $used = $this->model->countProducts($id);
        if ($used > 0) {
            setFlash('danger', 'Kategori "' . $category['name'] . '" tidak bisa dihapus karena masih dipakai ' . $used . ' barang.');
            redirect('/categories.php');
        }

        try {
            $this->model->delete($id);
            setFlash('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
        } catch (PDOException $e) {
            // Jaga-jaga jika ada relasi lain yang menahan penghapusan
            setFlash('danger', 'Kategori tidak dapat dihapus karena masih berelasi dengan data lain.');
        }

        redirect('/categories.php');
    }
}
