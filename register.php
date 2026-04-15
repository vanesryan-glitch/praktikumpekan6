<?php
session_start();
include 'koneksi.php';
include 'Auth.php';

$auth = new Auth($koneksi);

if ($auth->cekLogin()) {
    header("Location: index.php");
    exit;
}

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $konfirmasi = trim($_POST['konfirmasi']);

    $hasil = $auth->register($username, $password, $konfirmasi);
    if ($hasil['status']) {
        $success = $hasil['username'];
    } else {
        $error = $hasil['pesan'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Noted</title>
    <link rel="stylesheet" href="stylee.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">

<div class="bg-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    <div class="shape shape-4"></div>
</div>

<?php if ($success): ?>
<div class="result-wrapper">
    <div class="result-brand">
        <i class="ri-graduation-cap-line"></i>
        <span>Smart Noted</span>
    </div>
    <div class="result-card">
        <div class="success-icon"><i class="ri-check-line"></i></div>
        <h2>Registrasi Berhasil!</h2>
        <p>
            Akun dengan username
            <span class="uname"><?= htmlspecialchars($success) ?></span>
            telah berhasil dibuat. Silakan login untuk mulai menggunakan sistem.
        </p>
        <a href="login.php" class="btn-login-link">
            <i class="ri-login-box-line"></i> Login Sekarang
        </a>
    </div>
</div>

<?php else: ?>
<div class="login-wrapper">
    <div class="login-brand">
        <i class="ri-graduation-cap-line"></i>
        <span>Smart Noted</span>
    </div>
    <div class="login-box">
        <h2>Buat Akun Baru</h2>
        <p class="subtitle">Daftar dan mulai gunakan Smart Noted</p>

        <?php if ($error): ?>
        <div class="alert-error">
            <i class="ri-error-warning-line"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <i class="ri-user-3-line"></i>
                <input type="text" name="username" placeholder="Username" required
                       value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>
            <div class="input-group">
                <i class="ri-lock-2-line"></i>
                <input type="password" name="password" placeholder="Password (min. 6 karakter)" required>
            </div>
            <div class="input-group">
                <i class="ri-lock-password-line"></i>
                <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>
            </div>
            <button type="submit">Register</button>
        </form>

        <p class="divider">Sudah punya akun?</p>
        <p class="register-link">Masuk sekarang — <a href="login.php">Login</a></p>
    </div>
</div>
<?php endif; ?>

</body>
</html>
