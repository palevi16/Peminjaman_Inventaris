<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: " . ($_SESSION['role'] === 'admin' ? "admin/index.php" : "user/index.php"));
    exit;
}

$error    = '';
$username = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id_user, nama_lengkap, username, password, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = (int) $user['id_user'];
            $_SESSION['nama']     = $user['nama_lengkap'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: user/index.php");
            }
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Sistem - STUDIO INV</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css'); ?>" rel="stylesheet">
</head>
<body class="login-page">

    <div class="login-split">
        <section class="login-brand-panel">
            <div class="login-emblem" aria-hidden="true">
                <svg width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="#F2AE7E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                </svg>
            </div>
            <h2 class="login-brand-title">STUDIO INV</h2>
            <p class="login-brand-desc">Pinjam peralatan studio, kamera, audio, hingga lighting.</p>
        </section>

        <section class="login-form-panel">
            <div class="login-form-box">
                <h1 class="login-heading">Selamat Datang.</h1>
                <p class="login-subtitle">Masuk menggunakan akun STUDIO INV Anda.</p>

                <?php if ($error !== ''): ?>
                    <div class="login-alert" role="alert">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold text-secondary mb-1">Username</label>
                        <input type="text" id="username" name="username" class="form-control login-input"
                            value="<?= htmlspecialchars($username); ?>"
                            placeholder="Masukkan username..." autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold text-secondary mb-1">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control login-input"
                            placeholder="Masukkan password...">
                    </div>

                    <button type="submit" name="login" class="btn btn-cokelat w-100">
                        Masuk ke Aplikasi &rarr;
                    </button>
                </form>

                <p class="text-muted text-center mt-4 mb-0" style="font-size: 11.5px;">v1.0 &mdash; STUDIO INV &copy; 2026</p>
            </div>
        </section>
    </div>

</body>
</html>
