<?php

/**
 * controllers/AuthController.php
 * Controller = pengatur alur: menerima input, memeriksa, memanggil model.
 */
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new User($pdo);
    }

    /**
     * Memproses login.
     * Jika berhasil: langsung diarahkan ke dashboard.
     * Jika gagal: mengembalikan pesan error dan username yang tadi diketik.
     */
    public function login(array $input): array
    {
        // Ambil input; pastikan berupa teks (bukan array hasil kiriman nakal)
        $username = is_string($input['username'] ?? null) ? trim($input['username']) : '';
        $password = is_string($input['password'] ?? null) ? $input['password'] : '';

        // 1. Periksa token CSRF
        if (!verifyCsrf($input['csrf_token'] ?? null)) {
            return [
                'error'    => 'Sesi formulir tidak valid. Silakan muat ulang halaman lalu coba lagi.',
                'username' => $username,
            ];
        }

        // 2. Validasi input di sisi server
        if ($username === '' || $password === '') {
            return [
                'error'    => 'Username dan password wajib diisi.',
                'username' => $username,
            ];
        }

        // 3. Cari user, lalu cocokkan password dengan hash
        $user = null;
        if (strlen($username) <= 50 && strlen($password) <= 255) {
            $user = $this->userModel->findByUsername($username);
        }

        if ($user === null || !password_verify($password, $user['password'])) {
            // Pesan sengaja dibuat umum
            return [
                'error'    => 'Username atau password salah.',
                'username' => $username,
            ];
        }

        // 4. Berhasil: simpan ke session lalu ke dashboard
        loginUser($user);
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    }
}
