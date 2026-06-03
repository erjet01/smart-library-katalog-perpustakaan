<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['user'])) {
    header("Location: ../user/index.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Smart Library</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
<div class="regis-container">
    <div class="regis-box">
        <div class="regis-header">
            <span class="logo">📚 Smart Library</span>
            <h2>Buat Akun Baru</h2>
            <p>Pendaftaran memerlukan persetujuan admin</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert-error">
                <?php
                $err = $_GET['error'];
                if ($err === 'exists')   echo 'Username sudah digunakan, coba yang lain.';
                elseif ($err === 'password') echo 'Password minimal 6 karakter.';
                else echo 'Pendaftaran gagal, silakan coba lagi.';
                ?>
            </div>
        <?php endif; ?>

        <div class="alert-info regis-alert-info">
            ℹ️ Setelah mendaftar, akun kamu akan diverifikasi oleh admin perpustakaan sebelum bisa digunakan.
        </div>

        <form action="../../controller/regisController.php" method="POST">
            <div class="input-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Nama lengkap kamu" required>
            </div>
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Buat username unik" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
            </div>
            <button type="submit" name="regis" class="btn-regis">Daftar Sekarang</button>
        </form>

        <div class="regis-footer">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>
</div>
</body>
</html>