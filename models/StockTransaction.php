<?php

/**
 * models/StockTransaction.php
 * Query untuk tabel "stock_transactions" dan perubahan stok pada "products".
 */

/**
 * Error khusus untuk kesalahan transaksi stok yang pesannya
 * aman ditampilkan ke pengguna.
 */
class StockException extends RuntimeException {}

class StockTransaction
{
    // Batas nilai kolom stok (INT UNSIGNED di MySQL)
    private const MAX_STOCK = 4294967295;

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

    /** Daftar barang untuk dropdown (lengkap dengan stok dan satuan). */
    public function getProductOptions(): array
    {
        return $this->pdo
            ->query('SELECT id, code, name, unit, stock FROM products ORDER BY name ASC')
            ->fetchAll();
    }

    /**
     * Mencatat BARANG MASUK dengan database transaction.
     * Langkah (semua atau tidak sama sekali):
     *   1. Kunci baris barang, baca stok terbaru
     *   2. Hitung stok baru
     *   3. Update stok barang
     *   4. Simpan riwayat transaksi
     *
     * Mengembalikan ringkasan hasil. Melempar StockException jika gagal.
     */
    public function recordStockIn(int $productId, int $userId, int $quantity, string $date, ?string $note): array
    {
        $this->pdo->beginTransaction();

        try {
            // 1. FOR UPDATE: kunci baris ini sampai transaksi selesai
            $stmt = $this->pdo->prepare('SELECT id, name, stock FROM products WHERE id = ? FOR UPDATE');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();

            if (!$product) {
                throw new StockException('Barang tidak ditemukan.');
            }

            // 2. Hitung stok sebelum dan sesudah
            $stockBefore = (int) $product['stock'];
            $stockAfter  = $stockBefore + $quantity;

            if ($stockAfter > self::MAX_STOCK) {
                throw new StockException('Jumlah stok melebihi batas maksimum yang dapat disimpan.');
            }

            // 3. Update stok barang
            $update = $this->pdo->prepare('UPDATE products SET stock = ? WHERE id = ?');
            $update->execute([$stockAfter, $productId]);

            // 4. Simpan riwayat transaksi (type "in" = barang masuk)
            $insert = $this->pdo->prepare(
                "INSERT INTO stock_transactions
                    (product_id, user_id, type, quantity, stock_before, stock_after, note, transaction_date)
                 VALUES (?, ?, 'in', ?, ?, ?, ?, ?)"
            );
            $insert->execute([$productId, $userId, $quantity, $stockBefore, $stockAfter, $note, $date]);

            // Semua langkah berhasil -> simpan permanen
            $this->pdo->commit();

            return [
                'product_name' => $product['name'],
                'stock_before' => $stockBefore,
                'stock_after'  => $stockAfter,
            ];
        } catch (Throwable $e) {
            // Ada yang gagal -> batalkan SEMUA perubahan
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e; // teruskan error ke pemanggil
        }
    }

    /** Menghitung jumlah transaksi barang masuk (sesuai pencarian). */
    public function countStockIn(string $search = ''): int
    {
        $sql = "SELECT COUNT(*)
                FROM stock_transactions t
                JOIN products p ON p.id = t.product_id
                WHERE t.type = 'in' AND (p.name LIKE :s1 OR p.code LIKE :s2)";

        $pattern = $this->likePattern($search);
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':s1', $pattern);
        $stmt->bindValue(':s2', $pattern);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /** Mengambil transaksi barang masuk untuk satu halaman (terbaru di atas). */
    public function getStockInPaginated(string $search, int $limit, int $offset): array
    {
        $sql = "SELECT t.id, t.transaction_date, t.quantity, t.stock_before, t.stock_after, t.note,
                       p.code, p.name AS product_name, p.unit,
                       u.name AS user_name
                FROM stock_transactions t
                JOIN products p ON p.id = t.product_id
                JOIN users u ON u.id = t.user_id
                WHERE t.type = 'in' AND (p.name LIKE :s1 OR p.code LIKE :s2)
                ORDER BY t.transaction_date DESC, t.id DESC
                LIMIT :limit OFFSET :offset";

        $pattern = $this->likePattern($search);
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':s1', $pattern);
        $stmt->bindValue(':s2', $pattern);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
