<?php
declare(strict_types=1);

require_once __DIR__ . '/config/auth.php';

if (currentUser() !== null) {
    header('Location: index.php');
    exit;
}

$errorMessage = '';
$usernameVal  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken(false);
    $usernameVal = trim((string) ($_POST['username'] ?? ''));
    $password    = (string) ($_POST['password'] ?? '');

    try {
        $user = attemptLogin($usernameVal, $password);
        if ($user !== null) {
            header('Location: index.php');
            exit;
        }
        $errorMessage = 'Username atau password tidak sesuai.';
    } catch (Throwable $e) {
        $errorMessage = 'Terjadi kesalahan koneksi database: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="assets/img/logo-jombang.png">
    <title>Login - BAPPERIDA Kabupaten Jombang</title>

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/dashboard.css" rel="stylesheet">

    <style>
        .login-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 72px 16px 28px;
            position: relative;
            overflow: hidden;
        }

        .login-bg-grid {
            position: fixed;
            inset: -48px;
            background-image:
                linear-gradient(to right, rgba(37, 99, 235, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(37, 99, 235, 0.05) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
            z-index: 0;
        }

        .login-theme-corner {
            position: fixed;
            top: 18px;
            right: 22px;
            z-index: 20;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            box-shadow: var(--card-shadow-hover);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .login-card-top {
            padding: 26px 28px 20px;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #0e7490 100%);
            color: #ffffff;
            text-align: center;
            position: relative;
        }

        html[data-theme="amoled"] .login-card-top {
            background: linear-gradient(135deg, #05070c 0%, #0b192c 60%, #083344 100%);
            border-bottom: 1px solid rgba(34, 211, 238, 0.2);
        }

        .login-logo {
            width: 68px;
            height: 68px;
            padding: 6px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.96);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
            margin-bottom: 12px;
        }

        .login-card-body {
            padding: 24px 28px 26px;
        }

        .demo-box {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 12px;
            background-color: var(--bg-surface-alt);
            border: 1px dashed var(--border-color);
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="login-shell">
    <div class="login-bg-grid" aria-hidden="true"></div>

    <div class="login-theme-corner">
        <div class="theme-switcher" role="group" aria-label="Pilih Tema Tampilan">
            <button type="button" class="theme-pill-btn" data-theme-value="light" title="Mode Terang">
                <i class="bi bi-sun-fill text-warning"></i><span>Terang</span>
            </button>
            <button type="button" class="theme-pill-btn" data-theme-value="dark" title="Mode Malam">
                <i class="bi bi-moon-stars-fill text-info"></i><span>Malam</span>
            </button>
            <button type="button" class="theme-pill-btn" data-theme-value="amoled" title="Mode AMOLED">
                <i class="bi bi-stars" style="color: #22d3ee;"></i><span>AMOLED</span>
            </button>
        </div>
    </div>

    <div class="login-card">
        <div class="login-card-top">
            <div class="login-logo">
                <img src="assets/img/logo-jombang.png" alt="Lambang Kabupaten Jombang" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <h1 class="h5 fw-bold mb-1">BAPPERIDA KABUPATEN JOMBANG</h1>
            <div class="small opacity-75">Badan Perencanaan Pembangunan, Riset, dan Inovasi Daerah</div>
        </div>

        <div class="login-card-body">
            <?php if ($errorMessage !== ''): ?>
                <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <div class="mb-3">
                    <label for="inpUsername" class="form-label small fw-semibold">Username</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="inpUsername" name="username" class="form-control"
                               value="<?= htmlspecialchars($usernameVal, ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="inpPassword" class="form-label small fw-semibold">Password</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="inpPassword" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                        <button type="button" id="btnTogglePwd" class="btn btn-outline-secondary" title="Lihat Password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-grid mt-3">
                    <button type="submit" class="btn-primary-luxury py-2">
                        <i class="bi bi-box-arrow-in-right"></i><span>Masuk ke Dashboard</span>
                    </button>
                </div>
            </form>

            <?php if (defined('APP_DEMO_MODE') && APP_DEMO_MODE): ?>
            <div class="demo-box">
                <div class="fw-semibold mb-2">
                    <i class="bi bi-key me-1 text-warning"></i>Akun Demo:
                </div>
                <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
                    <div>
                        <span class="badge bg-primary me-1">Admin</span>
                        <code>admin</code> / <code>admin123</code>
                        <div class="text-muted" style="font-size:11px;">Akses penuh + Input &amp; Import Excel</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 js-fill-demo"
                            data-user="admin" data-pass="admin123">Pakai</button>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <span class="badge bg-secondary me-1">Viewer</span>
                        <code>pimpinan</code> / <code>pimpinan123</code>
                        <div class="text-muted" style="font-size:11px;">Hanya melihat grafik &amp; laporan</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 js-fill-demo"
                            data-user="pimpinan" data-pass="pimpinan123">Pakai</button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-3 small text-muted text-center" style="position: relative; z-index: 10;">
        Copyright &copy; 2026 BAPPERIDA Kabupaten Jombang &middot; Pemerintah Kabupaten Jombang
    </div>
</div>

<script src="assets/js/theme.js"></script>
<script>
    document.getElementById('btnTogglePwd').addEventListener('click', function () {
        const pwd = document.getElementById('inpPassword');
        const icon = this.querySelector('i');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            pwd.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });

    document.querySelectorAll('.js-fill-demo').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('inpUsername').value = btn.dataset.user;
            document.getElementById('inpPassword').value = btn.dataset.pass;
        });
    });
</script>
</body>
</html>
