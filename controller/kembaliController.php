<?php
// controller/kembaliController.php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../view/auth/login.php");
    exit;
}

$id_pinjam = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_user   = (int) ($_SESSION['id_user'] ?? 0);

if ($id_pinjam <= 0 || $id_user <= 0) {
    echo "<script>alert('Gagal mengembalikan buku.'); window.location='../view/user/riwayat.php';</script>";
    exit;
}

// Cek peminjaman valid, milik user ini, dan masih Dipinjam
$stmt = mysqli_prepare($conn,
    "SELECT p.id_buku FROM peminjaman p
     WHERE p.id_pinjam = ? AND p.id_user = ? AND p.status = 'Dipinjam'
     LIMIT 1"
);
if (!$stmt) {
    echo "<script>alert('Terjadi kesalahan sistem.'); window.location='../view/user/riwayat.php';</script>";
    exit;
}

mysqli_stmt_bind_param($stmt, "ii", $id_pinjam, $id_user);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>alert('Gagal mengembalikan buku. Data tidak ditemukan atau sudah dikembalikan.'); window.location='../view/user/riwayat.php';</script>";
    exit;
}

$id_buku = (int) $data['id_buku'];
$tgl     = date('Y-m-d');

// Gunakan transaksi agar update status + stok konsisten
mysqli_begin_transaction($conn);
try {
    $u1 = mysqli_prepare($conn,
        "UPDATE peminjaman SET status = 'Dikembalikan', tgl_kembali = ? WHERE id_pinjam = ? AND id_user = ?"
    );
    mysqli_stmt_bind_param($u1, "sii", $tgl, $id_pinjam, $id_user);
    mysqli_stmt_execute($u1);
    mysqli_stmt_close($u1);

    $u2 = mysqli_prepare($conn,
        "UPDATE buku SET stok = stok + 1 WHERE id_buku = ?"
    );
    mysqli_stmt_bind_param($u2, "i", $id_buku);
    mysqli_stmt_execute($u2);
    mysqli_stmt_close($u2);

    mysqli_commit($conn);
    echo "<script>alert('Buku berhasil dikembalikan!'); window.location='../view/user/riwayat.php';</script>";
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "<script>alert('Gagal mengembalikan buku. Silakan coba lagi.'); window.location='../view/user/riwayat.php';</script>";
    exit;
}
