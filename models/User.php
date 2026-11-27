<?php

/**
 * models/User.php
 * Model = bagian yang berurusan dengan database.
 * Class ini khusus untuk tabel "users".
 */
class User
{
    private PDO $pdo;

    // Koneksi database diberikan dari luar (constructor)
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Mencari satu user berdasarkan username.
     * Mengembalikan array data user, atau null jika tidak ditemukan.
     */
    public function findByUsername(string $username): ?array
    {
        // Tanda ? adalah placeholder (prepared statement) -> aman dari SQL Injection
        $stmt = $this->pdo->prepare(
            'SELECT id, name, username, password, role
             FROM users
             WHERE username = ?
             LIMIT 1'
        );
        $stmt->execute([$username]);

        $user = $stmt->fetch();
        return $user ?: null; // fetch() mengembalikan false jika kosong
    }
}
