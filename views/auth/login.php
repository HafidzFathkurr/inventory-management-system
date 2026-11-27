<?php

/**
 * views/auth/login.php
 * Tampilan form login (hanya HTML, tanpa logika proses).
 * Variabel dari public/login.php:
 *   $error       -> pesan error (boleh kosong)
 *   $oldUsername -> username yang tadi diketik
 *   $loggedOut   -> true jika baru saja logout
 */
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?= e(APP_NAME) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-logo {
            font-size: 2.5rem;
            color: var(--primary);
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="card login-card">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <i class="bi bi-box-seam-fill login-logo"></i>
                    <h1 class="h4 mt-2 mb-1"><?= e(APP_NAME) ?></h1>
                    <p class="text-muted mb-0">Silakan login untuk melanjutkan</p>
                </div>

                <?php if ($loggedOut): ?>
                    <div class="alert alert-success py-2">Anda berhasil logout.</div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger py-2"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= BASE_URL ?>/login.php" novalidate>
                    <?= csrfField() ?>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="<?= e($oldUsername) ?>" maxlength="50"
                            autocomplete="username" autofocus required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            maxlength="255" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>

                <hr class="my-4">
                <p class="small text-muted mb-0">
                    <strong>Akun demo:</strong><br>
                    Admin: <code>admin</code> / <code>admin123</code><br>
                    Petugas: <code>petugas</code> / <code>petugas123</code>
                </p>

            </div>
        </div>
    </div>
</body>

</html>