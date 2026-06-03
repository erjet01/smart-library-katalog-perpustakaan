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
    <title>Approval Pinjam — Smart Library</title>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #1d4ed8;       
            --sidebar-bg: #ffffff;
            --main-bg: #f4f7fe;       
            --card-bg: #ffffff;
            --text-dark: #0f172a;
            --text-gray: #64748b;
            --radius-lg: 20px;
            --radius-md: 12px;
            --shadow-card: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding: 0; }
        body { background-color: var(--main-bg); display: flex; height: 100vh; overflow: hidden; color: var(--text-dark); }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Sidebar */
        .sidebar { width: 250px; background: var(--sidebar-bg); padding: 30px 20px; display: flex; flex-direction: column; height: 100%; box-shadow: 2px 0 10px rgba(0,0,0,0.02); z-index: 10; }
        .logo { font-size: 22px; font-weight: 800; color: var(--primary); margin-bottom: 40px; display: flex; align-items: center; gap: 10px; padding-left: 10px; }
        .menu-item { display: flex; align-items: center; justify-content: space-between; gap: 15px; padding: 12px 15px; margin-bottom: 8px; border-radius: var(--radius-md); color: var(--text-gray); text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s ease; }
        .menu-item.active { color: var(--primary); background: #eff6ff; }
        .menu-item:hover:not(.active) { background: #f8fafc; color: var(--text-dark); }
        .sidebar-footer { margin-top: auto; }
        .logout-link { color: #ef4444; }
        .notif-badge { background: #ef4444; color: white; padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 700; }

        /* Content */
        .panel-content { flex: 1; padding: 40px; overflow-y: auto; background: var(--main-bg); }
        .top-header { margin-bottom: 30px; }
        .panel-title { font-size: 24px; font-weight: 800; color: var(--text-dark); }
        .panel-subtitle { color: var(--text-gray); font-size: 14px; margin-top: 5px; }

        /* Tabs */
        .tab-nav { display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap; }
        .tab-btn { padding: 8px 18px; border-radius: 99px; background: var(--card-bg); border: 1px solid #e2e8f0; color: var(--text-gray); font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .tab-btn.active, .tab-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }

        /* Table */
        .table-container { background: var(--card-bg); border-radius: var(--radius-lg); padding: 20px; box-shadow: var(--shadow-card); overflow-x: auto; }
        .table-basic { width: 100%; border-collapse: collapse; }
        .table-basic th, .table-basic td { padding: 16px; text-align: left; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }
        .table-basic th { color: var(--text-gray); font-weight: 700; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; }

        /* Badges */
        .badge-setuju { background: #dcfce7; color: #166534; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; }
        .badge-tolak { background: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; }
        .badge-bukti { background: #e0e7ff; color: #3730a3; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; }
        .badge-warning { background: #fef9c3; color: #a16207; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; }

        /* Status */
        .status-Menunggu { background: #fef9c3; color: #a16207; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 600; display: inline-block; }
        .status-Dipinjam { background: #e0e7ff; color: #3730a3; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 600; display: inline-block; }
        .status-Dikembalikan { background: #f1f5f9; color: #475569; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 600; display: inline-block; }
        .status-Ditolak { background: #fee2e2; color: #991b1b; padding: 6px 12px; border-radius: 99px; font-size: 12px; font-weight: 600; display: inline-block; }
    </style>
</head>
<body>
<nav class="sidebar">
    <div class="logo">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        Smart Library
    </div>
    <a href="dashboard.php" class="menu-item">📚 Data Buku</a>
    <a href="tambah.php" class="menu-item">➕ Tambah Buku</a>
    <a href="user_pending.php" class="menu-item">
        <span>👥 Approval Anggota</span>
        <?php if ($pending_user > 0): ?><span class="notif-badge"><?= $pending_user ?></span><?php endif; ?>
    </a>
    <a href="pinjam_pending.php" class="menu-item active">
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
            <h3 class="panel-title">Data Peminjaman Buku</h3>
            <p class="panel-subtitle">Pantau status, tenggat waktu, dan persetujuan pinjaman.</p>
        </div>
    </div>

    <div class="tab-nav">
        <button class="tab-btn active" onclick="filterStatus('semua', this)">Semua Status</button>
        <button class="tab-btn" onclick="filterStatus('Menunggu', this)">Menunggu</button>
        <button class="tab-btn" onclick="filterStatus('Dipinjam', this)">Dipinjam</button>
        <button class="tab-btn" onclick="filterStatus('Dikembalikan', this)">Dikembalikan</button>
        <button class="tab-btn" onclick="filterStatus('Ditolak', this)">Ditolak</button>
    </div>

    <div class="table-container">
        <table class="table-basic">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tenggat Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelPinjam">
            <?php
            $q_pinjam = "SELECT p.*, b.judul, u.nama 
                         FROM peminjaman p 
                         JOIN buku b ON p.id_buku = b.id_buku 
                         JOIN user u ON p.id_user = u.id_user 
                         ORDER BY p.id_pinjam DESC";
            
            $res = mysqli_query($conn, $q_pinjam);
            
            while ($row = mysqli_fetch_array($res)):
                $is_terlambat = ($row['status'] === 'Dipinjam' && strtotime($row['tgl_kembali']) < time());
            ?>
                <tr data-status="<?= htmlspecialchars($row['status']) ?>">
                    <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['tgl_pinjam'] ?></td>
                    <td <?= $is_terlambat ? 'style="color:#dc2626;font-weight:700;"' : '' ?>>
                        <?= $row['tgl_kembali'] ?>
                    </td>
                    <td><span class="status-<?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    <td style="display: flex; gap: 8px;">
                        
                        <?php if ($row['status'] === 'Menunggu'): ?>
                            <a href="../../controller/approvePinjamController.php?id=<?= $row['id_pinjam'] ?>&aksi=setujui" 
                               class="badge-setuju" onclick="return confirm('Setujui?')">✅ Setuju</a>
                            <a href="../../controller/approvePinjamController.php?id=<?= $row['id_pinjam'] ?>&aksi=tolak" 
                               class="badge-tolak" onclick="return confirm('Tolak?')">✖ Tolak</a>
                        
                        <?php elseif ($row['status'] === 'Dipinjam' || $row['status'] === 'Dikembalikan'): ?>
                            <a href="bukti_pinjam.php?id=<?= $row['id_pinjam'] ?>" class="badge-bukti" target="_blank">🖨️ Bukti</a>
                            <?php if ($is_terlambat): ?>
                                <a href="../../controller/peringatanController.php?id=<?= $row['id_pinjam'] ?>" 
                                   class="badge-warning" onclick="return confirm('Kirim peringatan?')">⚠️ Peringatkan</a>
                            <?php endif; ?>
                        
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

<script>
function filterStatus(status, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#tabelPinjam tr').forEach(row => {
        row.style.display = (status === 'semua' || row.dataset.status === status) ? '' : 'none';
    });
}
</script>
</body>
</html>