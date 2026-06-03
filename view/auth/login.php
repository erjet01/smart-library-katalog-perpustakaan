<?php include '../../config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Smart Library</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
<div class="login-container">
    <div class="login-box">
        <div class="login-header">
            <span class="logo">📚 Smart Library</span>
            <h2>Selamat Datang Kembali</h2>
            <p>Masuk untuk mulai meminjam buku</p>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] === 'logout'): ?>
                <div class="alert-success">Kamu berhasil logout.</div>
            <?php elseif ($_GET['status'] === 'pending'): ?>
                <div class="alert-info">✅ Pendaftaran berhasil! Tunggu persetujuan admin sebelum bisa login.</div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="../../controller/loginController.php" method="POST">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn-login">Masuk</button>
        </form>

        <div class="login-footer">
            Belum punya akun? <a href="regis.php">Daftar sekarang</a>
        </div>
    </div>
</div>
</body>
</html>