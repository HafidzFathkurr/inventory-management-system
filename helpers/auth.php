<?php

/**
 * helpers/auth.php
 * Fungsi-fungsi untuk session, login, logout, dan pembatasan akses.
 */

/**
 * Memulai session dengan pengaturan cookie yang lebih aman.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,          // cookie hilang saat browser ditutup
            'path'     => '/',
            'httponly' => true,       // tidak bisa dibaca JavaScript
            'samesite' => 'Lax',      // tidak ikut terkirim dari situs lain (mengurangi CSRF)
        ]);
        session_start();
    }
}

/** Apakah pengunjung sudah login? */
function isLoggedIn(): bool
{
    return !empty($_SESSION['user']);
}

/** Mengambil data pengguna yang sedang login (atau null). */
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Menyimpan pengguna ke session setelah login berhasil.
 * Password TIDAK ikut disimpan di session.
 */
function loginUser(array $user): void
{
    // Ganti ID session agar aman dari session fixation
    session_regenerate_id(true);

    // Buat token CSRF baru untuk sesi yang baru
    unset($_SESSION['csrf_token']);

    $_SESSION['user'] = [
        'id'       => (int) $user['id'],
        'name'     => $user['name'],
        'username' => $user['username'],
        'role'     => $user['role'],
    ];
}

/** Menghapus session sepenuhnya (logout). */
function logoutUser(): void
{
    // Kosongkan semua data session
    $_SESSION = [];

    // Hapus cookie session di browser
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Hancurkan session di server
    session_destroy();
}

/**
 * Penjaga halaman: wajib login.
 * Jika belum login, arahkan ke halaman login.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

/**
 * Penjaga halaman: wajib punya salah satu role yang diizinkan.
 * Contoh: requireRole(['admin']);
 */
function requireRole(array $allowedRoles): void
{
    requireLogin();

    if (!in_array(currentUser()['role'], $allowedRoles, true)) {
        http_response_code(403); // 403 = Forbidden (dilarang)
        die('Akses ditolak. Anda tidak memiliki izin untuk membuka halaman ini.');
    }
}
