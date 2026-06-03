<?php
include __DIR__ . '/../../config/koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); exit;
}

$id_pinjam = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_pinjam === 0) { header("Location: pinjam_pending.php"); exit; }

$res = mysqli_query($conn,
    "SELECT p.*, u.nama, u.username, b.judul, b.penulis, b.kategori
     FROM peminjaman p
     JOIN user u ON p.id_user = u.id_user
     JOIN buku b ON p.id_buku = b.id_buku
     WHERE p.id_pinjam = '$id_pinjam'
     AND p.status IN ('Dipinjam','Dikembalikan')");

$d = mysqli_fetch_assoc($res);
if (!$d) { echo "Data tidak ditemukan."; exit; }

$no_bukti = 'SL-' . str_pad($d['id_pinjam'], 5, '0', STR_PAD_LEFT) . '-' . date('Y');
$tgl_cetak = date('d F Y, H:i');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman #<?= $no_bukti ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f0f4f8; display:flex; justify-content:center; padding:40px 20px; }

        .receipt {
            background:white;
            width:480px;
            border-radius:16px;
            overflow:hidden;
            box-shadow:0 8px 30px rgba(0,0,0,0.12);
        }

        .receipt-header {
            background:linear-gradient(135deg, #1a73e8, #0d47a1);
            color:white;
            padding:30px;
            text-align:center;
        }
        .receipt-header .logo { font-size:28px; font-weight:800; letter-spacing:-0.5px; }
        .receipt-header .sub  { font-size:13px; opacity:0.85; margin-top:4px; }
        .receipt-header .no-bukti { margin-top:14px; background:rgba(255,255,255,0.2); border-radius:8px; padding:8px 16px; display:inline-block; font-size:14px; font-weight:600; letter-spacing:1px; }

        .receipt-status {
            text-align:center;
            padding:18px;
            font-size:13px;
            font-weight:600;
            letter-spacing:0.5px;
        }
        .status-dipinjam   { background:#e3f2fd; color:#1565c0; }
        .status-dikembalikan { background:#e8f5e9; color:#2e7d32; }

        .receipt-body { padding:28px; }

        .section-title {
            font-size:11px;
            color:#a0aec0;
            letter-spacing:1px;
            text-transform:uppercase;
            font-weight:600;
            margin-bottom:14px;
            padding-bottom:6px;
            border-bottom:1px solid #edf2f7;
        }

        .info-row {
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
            font-size:14px;
        }
        .info-row .label { color:#718096; }
        .info-row .value { font-weight:600; color:#2d3748; text-align:right; max-width:60%; }

        .divider { border:none; border-top:1px dashed #e2e8f0; margin:22px 0; }

        .receipt-footer {
            background:#f7fafc;
            padding:20px 28px;
            text-align:center;
            border-top:1px solid #edf2f7;
        }
        .receipt-footer p { font-size:12px; color:#718096; margin-bottom:4px; }
        .receipt-footer .cetak { font-size:11px; color:#a0aec0; }

        .stamp {
            border:3px solid <?= $d['status']==='Dikembalikan' ? '#2e7d32' : '#1a73e8' ?>;
            color:<?= $d['status']==='Dikembalikan' ? '#2e7d32' : '#1a73e8' ?>;
            display:inline-block;
            padding:6px 20px;
            border-radius:8px;
            font-weight:800;
            font-size:18px;
            transform:rotate(-8deg);
            margin:10px 0;
            letter-spacing:2px;
        }

        .btn-area { text-align:center; margin-top:24px; }
        .btn-print { background:#1a73e8; color:white; padding:12px 30px; border:none; border-radius:10px; font-size:14px; font-weight:700; cursor:pointer; }
        .btn-back  { background:white; color:#718096; padding:12px 20px; border:1px solid #edf2f7; border-radius:10px; font-size:14px; cursor:pointer; margin-right:10px; text-decoration:none; display:inline-block; }

        @media print {
            body { background:white; padding:0; }
            .receipt { box-shadow:none; border-radius:0; width:100%; }
            .btn-area { display:none; }
        }
    </style>
</head>
<body>
<div>
    <div class="receipt">
        <div class="receipt-header">
            <div class="logo">📚 Smart Library</div>
            <div class="sub">Sistem Perpustakaan Digital</div>
            <div class="no-bukti"><?= $no_bukti ?></div>
        </div>

        <div class="receipt-status <?= $d['status']==='Dikembalikan' ? 'status-dikembalikan' : 'status-dipinjam' ?>">
            <?= $d['status'] === 'Dikembalikan' ? '✅ SUDAH DIKEMBALIKAN' : '📖 SEDANG DIPINJAM' ?>
        </div>

        <div class="receipt-body">
            <div class="section-title">Data Peminjam</div>
            <div class="info-row">
                <span class="label">Nama Lengkap</span>
                <span class="value"><?= htmlspecialchars($d['nama']) ?></span>
            </div>
            <div class="info-row">
                <span class="label">Username</span>
                <span class="value"><?= htmlspecialchars($d['username']) ?></span>
            </div>

            <hr class="divider">
            <div class="section-title">Data Buku</div>
            <div class="info-row">
                <span class="label">Judul Buku</span>
                <span class="value"><?= htmlspecialchars($d['judul']) ?></span>
            </div>
            <div class="info-row">
                <span class="label">Penulis</span>
                <span class="value"><?= htmlspecialchars($d['penulis']) ?></span>
            </div>
            <div class="info-row">
                <span class="label">Kategori</span>
                <span class="value"><?= htmlspecialchars($d['kategori']) ?></span>
            </div>

            <hr class="divider">
            <div class="section-title">Informasi Peminjaman</div>
            <div class="info-row">
                <span class="label">No. Bukti</span>
                <span class="value"><?= $no_bukti ?></span>
            </div>
            <div class="info-row">
                <span class="label">Tanggal Pinjam</span>
                <span class="value"><?= date('d F Y', strtotime($d['tgl_pinjam'])) ?></span>
            </div>
            <?php if ($d['tgl_kembali']): ?>
            <div class="info-row">
                <span class="label">Tanggal Kembali</span>
                <span class="value"><?= date('d F Y', strtotime($d['tgl_kembali'])) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($d['catatan_admin']): ?>
            <div class="info-row">
                <span class="label">Catatan Admin</span>
                <span class="value"><?= htmlspecialchars($d['catatan_admin']) ?></span>
            </div>
            <?php endif; ?>

            <div style="text-align:center; margin-top:20px;">
                <div class="stamp"><?= strtoupper($d['status']) ?></div>
            </div>
        </div>

        <div class="receipt-footer">
            <p>Dokumen ini merupakan bukti sah peminjaman buku</p>
            <p>Smart Library — Sistem Perpustakaan Internal</p>
            <div class="cetak">Dicetak pada: <?= $tgl_cetak ?></div>
        </div>
    </div>

    <div class="btn-area">
        <a href="pinjam_pending.php" class="btn-back">← Kembali</a>
        <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>
</div>
</body>
</html>