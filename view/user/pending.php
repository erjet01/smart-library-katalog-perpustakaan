<?php
include __DIR__ . '/../../config/koneksi.php';
if (!isset($_SESSION['id_user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];
$u_res = mysqli_query($conn, "SELECT nama, username, status_akun FROM user WHERE id_user='$id_user' LIMIT 1");
$user_data = mysqli_fetch_assoc($u_res);
if (!$user_data) {
    header("Location: ../../controller/logoutController.php");
    exit;
}

if ($user_data['status_akun'] === 'aktif') {
    header("Location: index.php");
    exit;
}
if ($user_data['status_akun'] === 'ditolak') {
    echo "<script>alert('Pendaftaran akun Anda ditolak oleh admin.'); window.location='../../controller/logoutController.php';</script>";
    exit;
}

// Hanya ambil beberapa buku untuk preview
$book_q = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC LIMIT 12");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library - Akun Pending</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
    <style>
        /* Tambahan sedikit CSS khusus halaman pending agar lebih rapi */
        .alert-pending {
            background: #fef9c3;
            color: #a16207;
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-card);
        }
        .locked-item {
            opacity: 0.5;
            cursor: not-allowed !important;
        }
        .locked-item:hover {
            transform: none !important;
            box-shadow: var(--shadow-card) !important;
        }
    </style>
</head>
<body>
    
    <nav class="sidebar">
        <div class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            Smart Library
        </div>
        
        <a href="#" class="menu-item active">🏠 Discover (Preview)</a>
        <a href="#" class="menu-item locked-item">🕒 Riwayat Pinjam 🔒</a>
        
        <div class="menu-bottom">
            <a href="../../controller/logoutController.php" class="menu-item logout-link">🚪 Logout</a>
        </div>
    </nav>

    <main class="content">
        <div class="top-header">
            <div class="search-container locked-item">
                <svg width="18" height="18" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" placeholder="Pencarian dikunci sementara..." disabled>
            </div>
            
            <div class="user-profile">
                <?php $nama_user = htmlspecialchars($user_data['nama'] ?? 'User'); ?>
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($nama_user) ?>&background=e0e7ff&color=1d4ed8" alt="Profile">
                <span><?= $nama_user ?></span>
            </div>
        </div>

        <div class="alert-pending">
            ⏳ <span><strong>Mohon Bersabar!</strong> Akun kamu saat ini sedang dalam antrean peninjauan oleh Admin.</span>
        </div>

        <div class="section-header">
            <h3 class="section-title">Preview Koleksi Buku</h3>
        </div>

        <div class="book-grid">
            <?php while ($b = mysqli_fetch_assoc($book_q)): 
                $judul_pendek = (strlen($b['judul']) > 35) ? substr($b['judul'],0,35).'...' : $b['judul'];
            ?>
                <div class="book-card locked-item" title="Fitur ini belum bisa diakses">
                    <img src="../../assets/img/<?= htmlspecialchars($b['gambar']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>" onerror="this.src='../../assets/img/default.jpg'">
                    <h4><?= htmlspecialchars($judul_pendek) ?></h4>
                    <p><?= htmlspecialchars($b['penulis']) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <aside class="detail-panel">
        <div style="background: var(--card-bg); width: 140px; height: 140px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; box-shadow: 0 15px 30px rgba(0,0,0,0.3);">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#1d4ed8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        
        <h2 class="detail-title">Akun Pending</h2>
        <p class="detail-author">Status: Menunggu Persetujuan</p>
        
        <div class="stat-divider" style="margin: 20px auto; width: 50px; height: 2px; background: var(--primary);"></div>
        
        <p class="detail-desc" style="text-align: center;">
            Halo, <strong><?= htmlspecialchars($user_data['nama']) ?></strong>!<br><br>
            Pendaftaran akunmu sudah kami terima. Saat ini kamu hanya bisa melihat-lihat (preview) koleksi buku kami.<br><br>
            Fitur membaca dan meminjam buku akan otomatis terbuka setelah Admin menyetujui akunmu. Cek kembali beberapa saat lagi ya!
        </p>
        
        <button class="btn-read btn-disabled" disabled style="margin-top: auto; opacity: 0.8;">
           Menunggu Admin... ⏳
        </button>
    </aside>

</body>
</html>