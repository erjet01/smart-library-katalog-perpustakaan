<?php
include __DIR__ . '/../../config/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku — Smart Library</title>
    <link rel="stylesheet" href="../../assets/css/tambah.css?v=<?= time(); ?>">
</head>
<body class="page-shell">

    <div style="width: 100%; display: flex; justify-content: center; align-items: center; padding: 20px;">
        <div class="form-container" style="margin: auto; width: 100%;">
            <h3 style="font-size: 22px; font-weight: 800; color: var(--text-dark); margin-bottom: 25px;">📖 Tambah Buku Baru</h3>
            
            <form action="../../controller/tambahController.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" placeholder="Contoh: Laskar Pelangi" required>
                </div>
                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" name="penulis" placeholder="Contoh: Andrea Hirata" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="Novel">Novel</option>
                        <option value="Sains">Sains</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Sejarah">Sejarah</option>
                        <option value="Biografi">Biografi</option>
                        <option value="Anak-anak">Anak-anak</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="stok" value="1" min="1" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" placeholder="Tulis sinopsis atau detail buku singkat..." rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Cover Buku (JPG/PNG)</label>
                    <input type="file" name="gambar" accept="image/*" required style="padding: 10px; background: white;">
                </div>
                
                <button type="submit" class="btn-simpan">Simpan Buku</button>
                <a href="dashboard.php" class="btn-batal">← Kembali ke Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>