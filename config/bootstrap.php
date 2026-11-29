<?php

/**
 * config/bootstrap.php
 * File "pintu masuk": memuat semua yang dibutuhkan setiap halaman.
 * Cukup tulis di awal halaman:
 *   require_once __DIR__ . '/../config/bootstrap.php';
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/pagination.php';

// Mulai session untuk semua halaman
startSecureSession();
