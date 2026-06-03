<?php
// controller/approveuserController.php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../view/auth/login.php");
    exit;
}

$id_user = isset($_GET['id'])   ? (int) $_GET['id']  : 0;
$aksi    = isset($_GET['aksi']) ? trim($_GET['aksi']) : '';

if ($id_user <= 0 || !in_array($aksi, ['setujui', 'tolak'])) {
    header("Location: ../view/admin/user_pending.php");
    exit;
}

// Cek user ada dan role-nya user
$cek = mysqli_prepare($conn,
    "SELECT id_user FROM user WHERE id_user = ? AND role = 'user' LIMIT 1"
);
if (!$cek) {
    header("Location: ../view/admin/user_pending.php");
    exit;
}

mysqli_stmt_bind_param($cek, "i", $id_user);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) === 0) {
    mysqli_stmt_close($cek);
    echo "<script>alert('User tidak ditemukan.'); window.location='../view/admin/user_pending.php';</script>";
    exit;
}
mysqli_stmt_close($cek);

if ($aksi === 'setujui') {
    $status   = 'aktif';
    $redirect = '../view/admin/user_pending.php?status=disetujui';
} else {
    $status   = 'ditolak';
    $redirect = '../view/admin/user_pending.php?status=ditolak';
}

$stmt = mysqli_prepare($conn,
    "UPDATE user SET status_akun = ? WHERE id_user = ? AND role = 'user'"
);
mysqli_stmt_bind_param($stmt, "si", $status, $id_user);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: $redirect");
exit;
