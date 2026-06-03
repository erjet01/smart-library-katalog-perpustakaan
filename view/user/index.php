<?php
include __DIR__ . '/../../config/koneksi.php';

// Validasi Session
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php"); 
    exit;
}

$id_user = (int) ($_SESSION['id_user'] ?? 0);
$user_status = 'aktif';

if ($id_user > 0) {
    $q_status = mysqli_query($conn, "SELECT status_akun FROM user WHERE id_user='$id_user' LIMIT 1");
    if ($q_status && mysqli_num_rows($q_status) > 0) {
        $user_status = mysqli_fetch_assoc($q_status)['status_akun'];
    }
}

if ($user_status === 'pending') {
    header("Location: pending.php");
    exit;
}

// Logic Filter & Sort
$kategori_aktif = isset($_GET['kategori']) ? trim($_GET['kategori']) : 'Semua';
$kategori_safe  = mysqli_real_escape_string($conn, $kategori_aktif);
$sort_aktif     = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

$order_sql = "id_buku DESC";
if ($sort_aktif === 'judul_asc') $order_sql = "judul ASC";
if ($sort_aktif === 'stok_desc') $order_sql = "stok DESC, id_buku DESC";

$where_kategori = ($kategori_aktif !== '' && strtolower($kategori_aktif) !== 'semua')
    ? "WHERE kategori = '$kategori_safe'"
    : "";

$kategori_q = mysqli_query($conn, "SELECT DISTINCT kategori FROM buku WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library - Discover</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>
    
    <nav class="sidebar">
        <div class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-book-open"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            Smart Library
        </div>
        
        <a href="index.php" class="menu-item active">🏠 Discover</a>
        <a href="riwayat.php" class="menu-item">🕒 Riwayat Pinjam</a>
        
        <div class="menu-bottom">
            <a href="../../controller/logoutController.php" class="menu-item logout-link">🚪 Logout</a>
        </div>
    </nav>

    <main class="content">
        <div class="top-header">
            <div class="search-container">
                <svg width="18" height="18" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="searchInput" placeholder="Search your favourite books..." oninput="filterBuku()">
            </div>
            
            <div class="user-profile">
                <?php $nama_user = htmlspecialchars($_SESSION['nama'] ?? $_SESSION['user']); ?>
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($nama_user) ?>&background=e0e7ff&color=1d4ed8" alt="Profile">
                <span><?= $nama_user ?></span>
            </div>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
            <div class="alert-sukses">🎉 Pengajuan pinjam berhasil dikirim! Silakan tunggu persetujuan.</div>
        <?php endif; ?>

        <div class="section-header">
            <h3 class="section-title">Categories</h3>
        </div>
        <div class="category-pills">
            <a href="index.php?kategori=Semua&sort=<?= urlencode($sort_aktif) ?>" class="chip <?= (strtolower($kategori_aktif) === 'semua' || $kategori_aktif === '') ? 'active' : '' ?>">All</a>
            <?php while ($kat = mysqli_fetch_assoc($kategori_q)): ?>
                <?php $is_active = ($kategori_aktif === $kat['kategori']) ? 'active' : ''; ?>
                <a href="index.php?kategori=<?= urlencode($kat['kategori']) ?>&sort=<?= urlencode($sort_aktif) ?>" class="chip <?= $is_active ?>">
                    <?= htmlspecialchars($kat['kategori']) ?>
                </a>
            <?php endwhile; ?>
        </div>

        <div class="section-header">
            <h3 class="section-title">Recommended</h3>
            <form method="GET" style="margin: 0;">
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_aktif) ?>">
                <select name="sort" class="sort-select" onchange="this.form.submit()">
                    <option value="terbaru" <?= $sort_aktif === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="judul_asc" <?= $sort_aktif === 'judul_asc' ? 'selected' : '' ?>>Judul A-Z</option>
                    <option value="stok_desc" <?= $sort_aktif === 'stok_desc' ? 'selected' : '' ?>>Stok Terbanyak</option>
                </select>
            </form>
        </div>

        <div class="book-grid" id="bookGrid">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM buku $where_kategori ORDER BY $order_sql");
            
            if (mysqli_num_rows($query) === 0): ?>
                <p style="color: var(--text-gray);">Belum ada buku pada kategori ini.</p>
            <?php endif;

            while ($b = mysqli_fetch_array($query)):
                $judul_pendek = (strlen($b['judul']) > 35) ? substr($b['judul'],0,35).'...' : $b['judul'];
            ?>
                <div class="book-card"
                     onclick="location.href='index.php?id=<?= $b['id_buku'] ?>&kategori=<?= urlencode($kategori_aktif) ?>&sort=<?= urlencode($sort_aktif) ?>'"
                     data-judul="<?= strtolower(htmlspecialchars($b['judul'])) ?>"
                     data-penulis="<?= strtolower(htmlspecialchars($b['penulis'])) ?>">
                    
                    <img src="../../assets/img/<?= $b['gambar'] ?>" alt="<?= htmlspecialchars($b['judul']) ?>" onerror="this.src='../../assets/img/default.jpg'">
                    <h4><?= htmlspecialchars($judul_pendek) ?></h4>
                    <p><?= htmlspecialchars($b['penulis']) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <aside class="detail-panel">
        <?php
        $id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $sql    = $id ? "SELECT * FROM buku WHERE id_buku=$id" : "SELECT * FROM buku LIMIT 1";
        $detail = mysqli_query($conn, $sql);
        $d      = mysqli_fetch_array($detail);
        
        if ($d): ?>
            <img src="../../assets/img/<?= $d['gambar'] ?>" class="detail-cover" alt="<?= htmlspecialchars($d['judul']) ?>" onerror="this.src='../../assets/img/default.jpg'">
            
            <h2 class="detail-title"><?= htmlspecialchars($d['judul']) ?></h2>
            <p class="detail-author"><?= htmlspecialchars($d['penulis']) ?></p>
            
            <div class="detail-stats">
                <div class="stat-item">
                    <span class="stat-val"><?= $d['stok'] ?></span>
                    <span class="stat-lbl">Tersedia</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-val">4.8</span>
                    <span class="stat-lbl">Rating</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-val"><?= htmlspecialchars($d['kategori']) ?></span>
                    <span class="stat-lbl">Kategori</span>
                </div>
            </div>
            
            <p class="detail-desc">
                <?= htmlspecialchars(substr($d['deskripsi'] ?? 'Buku ini merupakan bagian dari koleksi perpustakaan pintar kami.', 0, 180)) ?>...
            </p>
            
            <?php if ($d['stok'] > 0): ?>
                <a href="../../controller/pinjamController.php?id=<?= $d['id_buku'] ?>" class="btn-read" onclick="return confirm('Ajukan pinjam buku ini?')">
                   Read Now 📖
                </a>
            <?php else: ?>
                <button class="btn-read btn-disabled" disabled>Stok Habis</button>
            <?php endif; ?>
            
        <?php else: ?>
            <p style="color:#94a3b8; margin-top:100px;">Pilih buku untuk melihat detailnya.</p>
        <?php endif; ?>
    </aside>

    <script>
    function filterBuku() {
        const kata = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.book-card').forEach(card => {
            const ok = card.dataset.judul.includes(kata) || card.dataset.penulis.includes(kata);
            card.style.display = ok ? '' : 'none';
        });
    }
    </script>
</body>
</html>