<?php

/**
 * models/Category.php
 * Semua query database untuk tabel "categories".
 */
class Category
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Membuat pola pencarian LIKE.
     * Karakter khusus % dan _ di-escape agar dibaca sebagai teks biasa.
     */
    private function likePattern(string $search): string
    {
        return '%' . addcslashes($search, '%_') . '%';
    }

    /** Menghitung jumlah kategori (sesuai kata pencarian). */
    public function count(string $search = ''): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE name LIKE :search');
        $stmt->bindValue(':search', $this->likePattern($search));
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Mengambil kategori untuk satu halaman, sekalian menghitung
     * berapa barang di tiap kategori (LEFT JOIN + COUNT).
     */
    public function getPaginated(string $search, int $limit, int $offset): array
    {
        $sql = 'SELECT c.id, c.name, c.description, c.created_at,
                       COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                WHERE c.name LIKE :search
                GROUP BY c.id
                ORDER BY c.name ASC
                LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':search', $this->likePattern($search));
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Mengambil satu kategori berdasarkan id (atau null). */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, description FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Mengecek apakah nama sudah dipakai kategori lain.
     * $excludeId dipakai saat edit agar nama miliknya sendiri tidak dihitung.
     */
    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE name = ? AND id != ?');
        $stmt->execute([$name, $excludeId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Menambah kategori baru. Deskripsi kosong disimpan sebagai NULL. */
    public function create(string $name, string $description): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
        $stmt->execute([$name, $description !== '' ? $description : null]);
    }

    /** Mengubah kategori. */
    public function update(int $id, string $name, string $description): void
    {
        $stmt = $this->pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
        $stmt->execute([$name, $description !== '' ? $description : null, $id]);
    }

    /** Menghapus kategori. */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
    }

    /** Menghitung jumlah barang yang memakai kategori ini. */
    public function countProducts(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM products WHERE category_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }
}
