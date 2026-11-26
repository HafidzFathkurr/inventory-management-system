<?php

/**
 * public/index.php
 * Mengalihkan pengunjung ke dashboard.
 * (Tahap 3: akan diarahkan ke login jika belum masuk.)
 */
require_once __DIR__ . '/../config/config.php';

header('Location: ' . BASE_URL . '/dashboard.php');
exit;
