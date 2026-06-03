<?php
// controller/hapusController.php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../view/auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: ../view/admin/dashboard.php");
    exit;
}

// Ambil data gambar buku sebelum dihapus
$stmt = mysqli_prepare($conn, "SELECT gambar FROM buku WHERE id_buku = ? LIMIT 1");
if (!$stmt) {
    header("Location: ../view/admin/dashboard.php?status=error");
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$buku) {
    header("Location: ../view/admin/dashboard.php?status=notfound");
    exit;
}

// Hapus file gambar jika ada
if (!empty($buku['gambar'])) {
    $path_gambar = __DIR__ . '/../assets/img/' . $buku['gambar'];
    if (file_exists($path_gambar)) {
        unlink($path_gambar);
    }
}

// Hapus dari database
$del = mysqli_prepare($conn, "DELETE FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($del, "i", $id);
mysqli_stmt_execute($del);
mysqli_stmt_close($del);

header("Location: ../view/admin/dashboard.php?status=hapus");
exit;
