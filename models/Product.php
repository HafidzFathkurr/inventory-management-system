<?php

/**
 * models/Product.php
 * Semua query database untuk tabel "products".
 * Perhatian: kolom stok TIDAK diubah di sini. Stok hanya berubah
 * lewat transaksi barang masuk/keluar (Tahap 7 dan 8).
 */
class Product
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Membuat pola pencarian LIKE (karakter % dan _ di-escape). */
    private function likePattern(string $search): string
    {
        return '%' . addcslashes($search, '%_') . '%';
    }

    /**
     * Menyusun kondisi WHERE sesuai filter yang dipakai.
     * Mengembalikan [teks WHERE, daftar parameter].
     */
    private function buildFilter(string $search, int $categoryId): array
    {
        $pattern    = $this->likePattern($search);
        $conditions = ['(p.name LIKE :s1 OR p.code LIKE :s2)'];
        $params     = [':s1' => $pattern, ':s2' => $pattern];

        // Filter kategori hanya dipasang jika ada kategori yang dipilih
        if ($categoryId > 0) {
            $conditions[]            = 'p.category_id = :category_id';
            $params[':category_id']  = $categoryId;
        }

        return ['WHERE ' . implode(' AND ', $conditions), $params];
    }

    /** Memasang semua parameter ke statement (angka sebagai INT, lainnya teks). */
    private function bindParams(PDOStatement $stmt, array $params): void
    {
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
    }

    /** Menghitung jumlah barang sesuai filter. */
    public function count(string $search = '', int $categoryId = 0): int
    {
        [$where, $params] = $this->buildFilter($search, $categoryId);

        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM products p ' . $where);
        $this->bindParams($stmt, $params);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /** Mengambil barang untuk satu halaman (JOIN dengan kategori dan supplier). */
    public function getPaginated(string $search, int $categoryId, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildFilter($search, $categoryId);

        $sql = 'SELECT p.id, p.code, p.name, p.unit, p.price, p.stock, p.min_stock,
                       c.name AS category_name,
                       s.name AS supplier_name
                FROM products p
                JOIN categories c ON c.id = p.category_id
                LEFT JOIN suppliers s ON s.id = p.supplier_id '
            . $where . '
                ORDER BY p.name ASC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);
        $this->bindParams($stmt, $params);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Mengambil satu barang lengkap dengan info kategori dan supplier (atau null). */
    public function find(int $id): ?array
    {
        $sql = 'SELECT p.*,
                       c.name AS category_name,
                       s.name AS supplier_name,
                       s.contact_person AS supplier_contact,
                       s.phone AS supplier_phone,
                       s.email AS supplier_email
                FROM products p
                JOIN categories c ON c.id = p.category_id
                LEFT JOIN suppliers s ON s.id = p.supplier_id
                WHERE p.id = ?';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Apakah kode barang sudah dipakai barang lain? */
    public function codeExists(string $code, ?int $excludeId = null): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM products WHERE code = ? AND id != ?');
        $stmt->execute([$code, $excludeId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Apakah kategori dengan id ini ada? */
    public function categoryExists(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Apakah supplier dengan id ini ada? */
    public function supplierExists(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM suppliers WHERE id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Daftar kategori untuk dropdown (id dan nama). */
    public function getCategoryOptions(): array
    {
        return $this->pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
    }

    /** Daftar supplier untuk dropdown (id dan nama). */
    public function getSupplierOptions(): array
    {
        return $this->pdo->query('SELECT id, name FROM suppliers ORDER BY name ASC')->fetchAll();
    }

    /**
     * Menambah barang baru. Stok tidak diisi di sini (otomatis 0 dari default tabel).
     * $data berisi: code, name, category_id, supplier_id, unit, price, min_stock, description.
     */
    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (code, name, category_id, supplier_id, unit, price, min_stock, description)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['code'],
            $data['name'],
            $data['category_id'],
            $data['supplier_id'],   // boleh NULL
            $data['unit'],
            $data['price'],
            $data['min_stock'],
            $data['description'] !== '' ? $data['description'] : null,
        ]);
    }

    /** Mengubah data barang (kolom stok sengaja tidak disentuh). */
    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products
             SET code = ?, name = ?, category_id = ?, supplier_id = ?,
                 unit = ?, price = ?, min_stock = ?, description = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['code'],
            $data['name'],
            $data['category_id'],
            $data['supplier_id'],
            $data['unit'],
            $data['price'],
            $data['min_stock'],
            $data['description'] !== '' ? $data['description'] : null,
            $id,
        ]);
    }

    /** Menghapus barang. */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
    }

    /** Menghitung riwayat transaksi milik barang ini. */
    public function countTransactions(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM stock_transactions WHERE product_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }
}
