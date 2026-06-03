<?php
// controller/regisController.php
include __DIR__ . '/../config/koneksi.php';

if (isset($_POST['regis'])) {
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $role     = 'user'; // Selalu user, admin tidak bisa daftar sendiri

    // Validasi password minimal 6 karakter
    if (strlen($password) < 6) {
        header("Location: ../view/auth/regis.php?error=password");
        exit;
    }

    // Cek username sudah ada
    $cek = mysqli_query($conn, "SELECT id_user FROM user WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: ../view/auth/regis.php?error=exists");
        exit;
    }

    // Simpan dengan status pending — menunggu persetujuan admin
    $query = "INSERT INTO user (nama, username, password, role, status_akun)
              VALUES ('$nama', '$username', '$password', 'user', 'pending')";

    if (mysqli_query($conn, $query)) {
        header("Location: ../view/auth/login.php?status=pending");
        exit;
    } else {
        header("Location: ../view/auth/regis.php?error=failed");
        exit;
    }
}
?>