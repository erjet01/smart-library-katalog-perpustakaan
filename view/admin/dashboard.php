<?php
include __DIR__ . '/../../config/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}

// Hitung notifikasi
$pending_user  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM user WHERE status_akun='pending'"))['c'];
$pending_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM peminjaman WHERE status='Menunggu'"))['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Smart Library</title>
    <link rel="stylesheet" href="../../assets/css/tambah.css?v=<?= time(); ?>">
</head>
<body class="page-shell">
    
<nav class="sidebar">
    <div class="logo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        Smart Library
    </div>
    
    <a href="dashboard.php" class="menu-item active">📚 Data Buku</a>
    <a href="tambah.php" class="menu-item">➕ Tambah Buku</a>
    <a href="user_pending.php" class="menu-item">
        <span>👥 Approval Anggota</span>
        <?php if ($pending_user > 0): ?><span class="notif-badge"><?= $pending_user ?></span><?php endif; ?>
    </a>
    <a href="pinjam_pending.php" class="menu-item">
        <span>📝 Approval Pinjam</span>
        <?php if ($pending_pinjam > 0): ?><span class="notif-badge"><?= $pending_pinjam ?></span><?php endif; ?>
    </a>
    
    <div class="sidebar-footer">
        <a href="../../controller/logoutController.php" class="menu-item logout-link">🚪 Logout</a>
    </div>
</nav>

<main class="panel-content">
    <div class="top-header">
        <div>
            <h3 class="panel-title">Kelola Katalog Buku</h3>
            <p class="panel-subtitle">Dashboard manajemen perpustakaan.</p>
        </div>
        
        <div class="search-container">
            <svg width="18" height="18" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="searchAdmin" placeholder="Cari buku berdasarkan judul..." oninput="filterTabel()">
        </div>
    </div>

    <div class="table-container">
        <table class="table-basic" id="tabelBuku">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
            while ($row = mysqli_fetch_array($res)):
                $stok_class = $row['stok'] > 0 ? 'stok-ok' : 'stok-habis';
            ?>
                <tr data-judul="<?= strtolower(htmlspecialchars($row['judul'])) ?>" data-penulis="<?= strtolower(htmlspecialchars($row['penulis'])) ?>">
                    <td>
                        <img src="../../assets/img/<?= $row['gambar'] ?>" width="45" height="60" style="border-radius: 6px; object-fit: cover;" onerror="this.src='../../assets/img/default.jpg'">
                    </td>
                    <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                    <td><?= htmlspecialchars($row['penulis']) ?></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td class="<?= $stok_class ?>"><?= $row['stok'] ?></td>
                    <td>
                        <a href="../../controller/hapusController.php?id=<?= $row['id_buku'] ?>"
                           class="badge badge-hapus"
                           onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
function filterTabel() {
    const kata = document.getElementById('searchAdmin').value.toLowerCase();
    document.querySelectorAll('#tabelBuku tbody tr').forEach(row => {
        const ok = row.dataset.judul.includes(kata) || row.dataset.penulis.includes(kata);
        row.style.display = ok ? '' : 'none';
    });
}
</script>
</body>
</html>