<?php
// controller/approvepinjamController.php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../view/auth/login.php");
    exit;
}

$id_pinjam = isset($_GET['id'])   ? (int) $_GET['id']   : 0;
$aksi      = isset($_GET['aksi']) ? trim($_GET['aksi'])  : '';
$catatan   = isset($_POST['catatan'])
    ? mysqli_real_escape_string($conn, trim($_POST['catatan']))
    : '';

if ($id_pinjam <= 0 || !in_array($aksi, ['setujui', 'tolak'])) {
    header("Location: ../view/admin/pinjam_pending.php");
    exit;
}

// Ambil data peminjaman — JOIN buku agar dapat stok sekaligus
// Tidak filter status di sini agar tidak gagal karena beda kapital huruf
$stmt = mysqli_prepare($conn,
    "SELECT p.*, b.stok FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_pinjam = ? LIMIT 1"
);
if (!$stmt) {
    echo "<script>alert('Terjadi kesalahan query.'); window.location='../view/admin/pinjam_pending.php';</script>";
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id_pinjam);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    echo "<script>alert('Data peminjaman tidak ditemukan.'); window.location='../view/admin/pinjam_pending.php';</script>";
    exit;
}

// Cek status pakai strtolower agar tidak sensitif huruf kapital
if (strtolower($data['status']) !== 'menunggu') {
    echo "<script>alert('Data sudah diproses sebelumnya (status: " . htmlspecialchars($data['status']) . ").'); window.location='../view/admin/pinjam_pending.php';</script>";
    exit;
}

if ($aksi === 'setujui') {
    $id_buku = (int) $data['id_buku'];

    // Cek stok real-time sekali lagi
    $stmt2 = mysqli_prepare($conn, "SELECT stok FROM buku WHERE id_buku = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt2, "i", $id_buku);
    mysqli_stmt_execute($stmt2);
    $res2 = mysqli_stmt_get_result($stmt2);
    $buku = mysqli_fetch_assoc($res2);
    mysqli_stmt_close($stmt2);

    if (!$buku || (int) $buku['stok'] < 1) {
        echo "<script>alert('Stok buku sudah habis, tidak bisa disetujui!'); window.location='../view/admin/pinjam_pending.php';</script>";
        exit;
    }

    // Gunakan transaksi agar update status + stok konsisten
    mysqli_begin_transaction($conn);
    try {
        $u1 = mysqli_prepare($conn,
            "UPDATE peminjaman SET status = 'Dipinjam', catatan_admin = ? WHERE id_pinjam = ? AND status = 'Menunggu'"
        );
        mysqli_stmt_bind_param($u1, "si", $catatan, $id_pinjam);
        mysqli_stmt_execute($u1);
        $affected = mysqli_stmt_affected_rows($u1);
        mysqli_stmt_close($u1);

        if ($affected === 0) {
            throw new Exception("Data sudah diproses oleh admin lain.");
        }

        $u2 = mysqli_prepare($conn,
            "UPDATE buku SET stok = stok - 1 WHERE id_buku = ? AND stok > 0"
        );
        mysqli_stmt_bind_param($u2, "i", $id_buku);
        mysqli_stmt_execute($u2);
        $affected2 = mysqli_stmt_affected_rows($u2);
        mysqli_stmt_close($u2);

        if ($affected2 === 0) {
            throw new Exception("Stok buku sudah habis saat diproses.");
        }

        mysqli_commit($conn);
        header("Location: ../view/admin/pinjam_pending.php?status=disetujui");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        $msg = htmlspecialchars($e->getMessage());
        echo "<script>alert('Gagal menyetujui: $msg'); window.location='../view/admin/pinjam_pending.php';</script>";
        exit;
    }

} else {
    // Aksi tolak
    $stmt3 = mysqli_prepare($conn,
        "UPDATE peminjaman SET status = 'Ditolak', catatan_admin = ? WHERE id_pinjam = ?"
    );
    mysqli_stmt_bind_param($stmt3, "si", $catatan, $id_pinjam);
    mysqli_stmt_execute($stmt3);
    mysqli_stmt_close($stmt3);

    header("Location: ../view/admin/pinjam_pending.php?status=ditolak");
    exit;
}
