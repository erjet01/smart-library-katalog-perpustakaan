<?php
// controller/loginController.php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_POST['login'])) {
    header("Location: ../view/auth/login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo "<script>alert('Username dan password tidak boleh kosong!'); window.location='../view/auth/login.php';</script>";
    exit;
}

// Prepared statement — aman dari SQL Injection
$stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE username = ? LIMIT 1");
if (!$stmt) {
    echo "<script>alert('Terjadi kesalahan sistem.'); window.location='../view/auth/login.php';</script>";
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo "<script>alert('Username atau password salah!'); window.location='../view/auth/login.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Cek password plaintext langsung
if ($data['password'] !== $password) {
    echo "<script>alert('Username atau password salah!'); window.location='../view/auth/login.php';</script>";
    exit;
}

// Cek status akun untuk role user
if ($data['role'] === 'user') {
    if ($data['status_akun'] === 'pending') {
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['user']    = $data['username'];
        $_SESSION['nama']    = $data['nama'];
        $_SESSION['role']    = $data['role'];
        header("Location: ../view/user/pending.php");
        exit;
    }
    if ($data['status_akun'] === 'ditolak') {
        echo "<script>alert('Akun kamu ditolak oleh admin. Hubungi perpustakaan.'); window.location='../view/auth/login.php';</script>";
        exit;
    }
}

// Set session
$_SESSION['id_user'] = $data['id_user'];
$_SESSION['user']    = $data['username'];
$_SESSION['nama']    = $data['nama'];
$_SESSION['role']    = $data['role'];

if ($data['role'] === 'admin') {
    header("Location: ../view/admin/dashboard.php");
} else {
    header("Location: ../view/user/index.php");
}
exit;
