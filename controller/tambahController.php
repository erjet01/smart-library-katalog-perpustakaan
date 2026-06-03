<?php
include __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../view/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul    = trim($_POST['judul']);
    $penulis  = trim($_POST['penulis']);
    $kategori = trim($_POST['kategori']);
    $stok     = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    $nama_file = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $nama_file_asli = $_FILES['gambar']['name'];
        $source         = $_FILES['gambar']['tmp_name'];
        $folder         = __DIR__ . '/../assets/img/';

        $ekstensi  = pathinfo($nama_file_asli, PATHINFO_EXTENSION);
        $nama_file = time() . '_' . uniqid() . '.' . $ekstensi;

        if (!is_dir($folder)) mkdir($folder, 0755, true);
        move_uploaded_file($source, $folder . $nama_file);
    }

    $judul    = mysqli_real_escape_string($conn, $judul);
    $penulis  = mysqli_real_escape_string($conn, $penulis);
    $kategori = mysqli_real_escape_string($conn, $kategori);
    $deskripsi = mysqli_real_escape_string($conn, $deskripsi);

    $insert = mysqli_query($conn, "INSERT INTO buku (judul, penulis, kategori, stok, deskripsi, gambar) 
                                   VALUES ('$judul', '$penulis', '$kategori', '$stok', '$deskripsi', '$nama_file')");

    if ($insert) {
        header("Location: ../view/admin/dashboard.php?status=sukses");
        exit;
    } else {
        echo "<script>alert('Gagal menambah buku!'); window.history.back();</script>";
    }
}