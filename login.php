<?php
session_start();
include 'koneksi.php';
include 'Auth.php';

$auth = new Auth($koneksi);

if ($auth->cekLogin()) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $hasil = $auth->login($username, $password);
    if ($hasil['status']) {
        header("Location: index.php");
        exit;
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
    <title>Login - Smart Noted</title>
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

<div class="login-wrapper">

    <div class="login-brand">
        <i class="ri-graduation-cap-line"></i>
        <span>Smart Noted</span>
    </div>

    <div class="login-box">
        <h2>Selamat Datang</h2>
        <p class="subtitle">Masuk ke akun Smart Noted kamu</p>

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
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <p class="divider">Belum punya akun?</p>
        <p class="register-link">Daftar sekarang — <a href="register.php">Register</a></p>
    </div>

</div>

</body>
</html>
