<?php

/**
 * helpers/csrf.php
 * Perlindungan CSRF: token rahasia yang dipasang di setiap form.
 */

/**
 * Mengambil token CSRF milik session ini.
 * Jika belum ada, dibuat baru (32 byte acak -> 64 karakter heksadesimal).
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Menghasilkan input tersembunyi berisi token.
 * Pakai di dalam <form>: <?= csrfField() ?>
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/**
 * Memeriksa token kiriman form dengan token di session.
 * hash_equals membandingkan dengan cara aman dari serangan timing.
 */
function verifyCsrf($token): bool
{
    return !empty($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}
