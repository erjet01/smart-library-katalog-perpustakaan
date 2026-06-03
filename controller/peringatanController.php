<?php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../view/auth/login.php");
    exit;
}

$id_pinjam = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id_pinjam <= 0) {
    header("Location: ../view/admin/pinjam_pending.php");
    exit;
}

// Ambil tgl_kembali, bukan tgl_pinjam
$res = mysqli_query($conn, "SELECT id_pinjam, status, tgl_kembali, catatan_admin FROM peminjaman WHERE id_pinjam='$id_pinjam' LIMIT 1");
$data = mysqli_fetch_assoc($res);

if (!$data || $data['status'] !== 'Dipinjam') {
    echo "<script>alert('Peringatan hanya bisa diberikan pada status Dipinjam.'); window.location='../view/admin/pinjam_pending.php';</script>";
    exit;
}

// Cek keterlambatan berdasarkan tgl_kembali
if (strtotime($data['tgl_kembali']) >= time()) {
    echo "<script>alert('Buku belum melewati tenggat waktu pengembalian.'); window.location='../view/admin/pinjam_pending.php';</script>";
    exit;
}

// Hitung berapa hari telatnya dari tenggat waktu (tgl_kembali)
$hari_terlambat = (int) floor((time() - strtotime($data['tgl_kembali'])) / 86400);
if ($hari_terlambat < 1) $hari_terlambat = 1; // Minimal tercatat 1 hari jika baru telat hitungan jam

$now = date('Y-m-d H:i:s');
$pesan = "[Peringatan " . $now . "] Terlambat " . $hari_terlambat . " hari dari tenggat waktu.";
$catatan_lama = trim((string) $data['catatan_admin']);
$catatan_baru = $catatan_lama !== '' ? ($catatan_lama . "\n" . $pesan) : $pesan;
$catatan_baru = mysqli_real_escape_string($conn, $catatan_baru);

mysqli_query($conn, "UPDATE peminjaman SET catatan_admin='$catatan_baru' WHERE id_pinjam='$id_pinjam'");
header("Location: ../view/admin/pinjam_pending.php?status=peringatan");
exit;
?>
