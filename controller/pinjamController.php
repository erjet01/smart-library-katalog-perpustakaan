<?php
// controller/pinjamController.php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../view/auth/login.php");
    exit;
}

$id_user = (int) ($_SESSION['id_user'] ?? 0);
$id_buku = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_user <= 0) {
    header("Location: ../view/auth/login.php");
    exit;
}

$cek_user = mysqli_query($conn, "SELECT status_akun FROM user WHERE id_user='$id_user' LIMIT 1");
$status_user = ($cek_user && mysqli_num_rows($cek_user) > 0)
    ? mysqli_fetch_assoc($cek_user)['status_akun']
    : 'pending';

if ($status_user !== 'aktif') {
    echo "<script>alert('Akun kamu belum aktif. Tunggu persetujuan admin untuk meminjam buku.'); window.location='../view/user/pending.php';</script>";
    exit;
}

if ($id_buku > 0) {
    $cek_stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'");
    $buku     = mysqli_fetch_assoc($cek_stok);

    if (!$buku || (int) $buku['stok'] < 1) {
        echo "<script>alert('Maaf, stok buku sedang kosong!'); window.location='../view/user/index.php';</script>";
        exit;
    }

    $cek_aktif = mysqli_query($conn,
        "SELECT id_pinjam FROM peminjaman
         WHERE id_user='$id_user' AND id_buku='$id_buku'
         AND status IN ('Menunggu','Dipinjam')");

    if (mysqli_num_rows($cek_aktif) > 0) {
        echo "<script>alert('Kamu sudah meminjam atau mengajukan buku ini. Tunggu hingga dikembalikan atau disetujui.'); window.location='../view/user/index.php';</script>";
        exit;
    }

    $tgl_pinjam = date('Y-m-d');
    $insert = mysqli_query($conn,
        "INSERT INTO peminjaman (id_user, id_buku, tgl_pinjam, status)
         VALUES ('$id_user', '$id_buku', '$tgl_pinjam', 'Menunggu')");

    if ($insert) {
        echo "<script>alert('Pengajuan pinjam berhasil! Tunggu persetujuan admin.'); window.location='../view/user/riwayat.php';</script>";
    } else {
        echo "<script>alert('Gagal mengajukan peminjaman.'); window.location='../view/user/index.php';</script>";
    }
    exit;
}

header("Location: ../view/user/index.php");
exit;
