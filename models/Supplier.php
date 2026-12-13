<?php

/**
 * models/Supplier.php
 * Semua query database untuk tabel "suppliers".
 */
class Supplier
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

    /** Teks kosong diubah menjadi NULL agar tersimpan sebagai "tidak ada data". */
    private function nullIfEmpty(string $value): ?string
    {
        return $value !== '' ? $value : null;
    }

    /** Menghitung jumlah supplier (sesuai kata pencarian). */
    public function count(string $search = ''): int
    {
        $sql = 'SELECT COUNT(*) FROM suppliers
                WHERE name LIKE :s1 OR contact_person LIKE :s2 OR phone LIKE :s3';

        $pattern = $this->likePattern($search);
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':s1', $pattern);
        $stmt->bindValue(':s2', $pattern);
        $stmt->bindValue(':s3', $pattern);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /** Mengambil supplier untuk satu halaman + jumlah barang tiap supplier. */
    public function getPaginated(string $search, int $limit, int $offset): array
    {
        $sql = 'SELECT s.id, s.name, s.contact_person, s.phone, s.email, s.address,
                       COUNT(p.id) AS product_count
                FROM suppliers s
                LEFT JOIN products p ON p.supplier_id = s.id
                WHERE s.name LIKE :s1 OR s.contact_person LIKE :s2 OR s.phone LIKE :s3
                GROUP BY s.id
                ORDER BY s.name ASC
                LIMIT :limit OFFSET :offset';

        $pattern = $this->likePattern($search);
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':s1', $pattern);
        $stmt->bindValue(':s2', $pattern);
        $stmt->bindValue(':s3', $pattern);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Mengambil satu supplier berdasarkan id (atau null). */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, contact_person, phone, email, address FROM suppliers WHERE id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Menambah supplier baru. $data berisi: name, contact_person, phone, email, address. */
    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO suppliers (name, contact_person, phone, email, address)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $this->nullIfEmpty($data['contact_person']),
            $this->nullIfEmpty($data['phone']),
            $this->nullIfEmpty($data['email']),
            $this->nullIfEmpty($data['address']),
        ]);
    }

    /** Mengubah data supplier. */
    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE suppliers
             SET name = ?, contact_person = ?, phone = ?, email = ?, address = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['name'],
            $this->nullIfEmpty($data['contact_person']),
            $this->nullIfEmpty($data['phone']),
            $this->nullIfEmpty($data['email']),
            $this->nullIfEmpty($data['address']),
            $id,
        ]);
    }

    /** Menghapus supplier. Barang terkait otomatis menjadi tanpa supplier (SET NULL). */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM suppliers WHERE id = ?');
        $stmt->execute([$id]);
    }

    /** Menghitung jumlah barang yang memakai supplier ini. */
    public function countProducts(int $id): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM products WHERE supplier_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }
}
