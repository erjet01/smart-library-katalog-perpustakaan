<?php
include __DIR__ . '/../../config/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}
$pending_user   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM user WHERE status_akun='pending'"))['c'];
$pending_pinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM peminjaman WHERE status='Menunggu'"))['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Anggota — Smart Library</title>
    <link rel="stylesheet" href="../../assets/css/tambah.css?v=<?= time(); ?>">
</head>
<body class="page-shell">
<nav class="sidebar">
    <div class="logo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        Smart Library
    </div>
    <a href="dashboard.php" class="menu-item">📚 Data Buku</a>
    <a href="tambah.php" class="menu-item">➕ Tambah Buku</a>
    <a href="user_pending.php" class="menu-item active">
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
            <h3 class="panel-title">Approval Anggota Baru</h3>
            <p class="panel-subtitle">Kelola persetujuan akun pendaftar.</p>
        </div>
    </div>

    <div class="table-container">
        <table class="table-basic">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM user WHERE role='user' ORDER BY id_user DESC");
            while ($row = mysqli_fetch_array($res)):
                $status_class = 'status-' . $row['status_akun'];
                $status_label = ['pending'=>'Menunggu','aktif'=>'Aktif','ditolak'=>'Ditolak'][$row['status_akun']] ?? $row['status_akun'];
            ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= $row['tgl_daftar'] ?? '-' ?></td>
                    <td><span class="<?= $status_class ?>"><?= $status_label ?></span></td>
                    <td style="display: flex; gap: 8px;">
                        <?php if ($row['status_akun'] === 'pending'): ?>
                            <a href="../../controller/approveUserController.php?id=<?= $row['id_user'] ?>&aksi=setujui" 
                               class="badge-setuju" 
                               onclick="return confirm('Setujui pendaftaran <?= htmlspecialchars($row['nama']) ?>?')">✅ Setujui</a>
                            
                            <a href="../../controller/approveUserController.php?id=<?= $row['id_user'] ?>&aksi=tolak" 
                               class="badge-tolak" 
                               onclick="return confirm('Tolak pendaftaran <?= htmlspecialchars($row['nama']) ?>?')">✖ Tolak</a>
                        <?php else: ?>
                            <span style="color: #cbd5e1; font-weight: 500;">— Selesai —</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>