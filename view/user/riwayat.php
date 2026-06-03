<?php
include __DIR__ . '/../../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id_user = (int) ($_SESSION['id_user'] ?? 0);

$cek_user = mysqli_query($conn, "SELECT status_akun FROM user WHERE id_user='$id_user' LIMIT 1");
$status_user = ($cek_user && mysqli_num_rows($cek_user) > 0)
    ? mysqli_fetch_assoc($cek_user)['status_akun']
    : 'aktif';

if ($status_user === 'pending') {
    header("Location: pending.php");
    exit;
}

$res = mysqli_query($conn,
    "SELECT p.*, b.judul, b.penulis, b.gambar, b.kategori
     FROM peminjaman p
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_user = '$id_user'
     ORDER BY p.id_pinjam DESC");

$nama_user = htmlspecialchars($_SESSION['nama'] ?? $_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Library - Riwayat Pinjam</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= time(); ?>">
</head>
<body>

    <nav class="sidebar">
        <div class="logo">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            Smart Library
        </div>

        <a href="index.php" class="menu-item">🏠 Discover</a>
        <a href="riwayat.php" class="menu-item active">🕒 Riwayat Pinjam</a>

        <div class="menu-bottom">
            <a href="../../controller/logoutController.php" class="menu-item logout-link">🚪 Logout</a>
        </div>
    </nav>

    <main class="content content-full">
        <div class="top-header">
            <div class="search-container">
                <svg width="18" height="18" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="searchRiwayat" placeholder="Cari judul atau penulis..." oninput="filterRiwayat()">
            </div>

            <div class="user-profile">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($nama_user) ?>&background=e0e7ff&color=1d4ed8" alt="Profile">
                <span><?= $nama_user ?></span>
            </div>
        </div>

        <div class="section-header">
            <h3 class="section-title">Riwayat Peminjaman</h3>
            <a href="index.php" class="sort-select" style="text-decoration:none;">+ Pinjam Buku</a>
        </div>
        <p class="page-desc">Daftar buku yang pernah kamu ajukan atau pinjam.</p>

        <?php if (mysqli_num_rows($res) === 0): ?>
            <div class="empty-state-box">
                <p class="empty-icon">📭</p>
                <h4>Belum ada riwayat</h4>
                <p>Kamu belum pernah meminjam buku.</p>
                <a href="index.php" class="btn-read" style="width:auto; display:inline-block; margin-top:16px; padding:12px 24px;">Jelajahi Katalog</a>
            </div>
        <?php else: ?>
            <div class="history-grid" id="historyGrid">
                <?php while ($row = mysqli_fetch_array($res)):
                    $status_class = 'history-status-' . preg_replace('/[^a-zA-Z]/', '', $row['status']);
                ?>
                <article class="history-card"
                         data-judul="<?= strtolower(htmlspecialchars($row['judul'])) ?>"
                         data-penulis="<?= strtolower(htmlspecialchars($row['penulis'])) ?>">
                    <img src="../../assets/img/<?= htmlspecialchars($row['gambar']) ?>"
                         alt="<?= htmlspecialchars($row['judul']) ?>"
                         onerror="this.src='../../assets/img/default.jpg'">
                    <div class="history-body">
                        <h4><?= htmlspecialchars($row['judul']) ?></h4>
                        <p class="history-author"><?= htmlspecialchars($row['penulis']) ?></p>
                        <span class="history-category"><?= htmlspecialchars($row['kategori']) ?></span>

                        <div class="history-meta">
                            <div>
                                <span class="meta-lbl">Pinjam</span>
                                <span class="meta-val"><?= $row['tgl_pinjam'] ?></span>
                            </div>
                            <div>
                                <span class="meta-lbl">Kembali</span>
                                <span class="meta-val"><?= $row['tgl_kembali'] ?? '—' ?></span>
                            </div>
                        </div>

                        <span class="history-badge <?= $status_class ?>">
                            <?php
                            $labels = [
                                'Menunggu' => '⏳ Menunggu Persetujuan',
                                'Dipinjam' => '📖 Sedang Dipinjam',
                                'Dikembalikan' => '✅ Dikembalikan',
                                'Ditolak' => '✖ Ditolak Admin',
                            ];
                            echo $labels[$row['status']] ?? htmlspecialchars($row['status']);
                            ?>
                        </span>

                        <?php if (!empty($row['catatan_admin'])): ?>
                            <div style="margin-top: 12px; padding: 10px; background-color: #fef2f2; border-left: 4px solid #ef4444; border-radius: 6px; font-size: 13px; color: #991b1b;">
                                <strong>Pesan Admin:</strong><br>
                                <?= nl2br(htmlspecialchars($row['catatan_admin'])) ?>
                            </div>
                        <?php endif; ?>

                        <div class="history-actions">
                            <?php if ($row['status'] === 'Dipinjam'): ?>
                                <a href="../../controller/kembaliController.php?id=<?= $row['id_pinjam'] ?>"
                                   class="btn-action btn-primary-action"
                                   onclick="return confirm('Yakin ingin mengembalikan buku ini?')">🔄 Kembalikan</a>
                                <a href="bukti_user.php?id=<?= $row['id_pinjam'] ?>" class="btn-action btn-secondary-action" target="_blank">🖨️ Bukti</a>
                            <?php elseif ($row['status'] === 'Dikembalikan'): ?>
                                <a href="bukti_user.php?id=<?= $row['id_pinjam'] ?>" class="btn-action btn-secondary-action" target="_blank">🖨️ Bukti</a>
                            <?php elseif ($row['status'] === 'Menunggu'): ?>
                                <span class="history-hint">Menunggu persetujuan admin</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </main>

    <script>
    function filterRiwayat() {
        const kata = document.getElementById('searchRiwayat').value.toLowerCase();
        document.querySelectorAll('.history-card').forEach(card => {
            const ok = card.dataset.judul.includes(kata) || card.dataset.penulis.includes(kata);
            card.style.display = ok ? '' : 'none';
        });
    }
    </script>
</body>
</html>
