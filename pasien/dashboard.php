<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
cekPasien();
$activePage = 'dashboard';

$pid = $_SESSION['pasien_id'];
$pasien = $pdo->prepare("SELECT * FROM pasien WHERE id=?");
$pasien->execute([$pid]);
$p = $pasien->fetch();

$totalKunjungan = $pdo->prepare("SELECT COUNT(*) FROM konsultasi WHERE pasien_id=?");
$totalKunjungan->execute([$pid]);
$tk = $totalKunjungan->fetchColumn();

$chatAktif = $pdo->prepare("SELECT COUNT(*) FROM konsultasi WHERE pasien_id=? AND status='Berlangsung'");
$chatAktif->execute([$pid]);
$ca = $chatAktif->fetchColumn();

$konsulTerakhir = $pdo->prepare("
  SELECT k.*, d.nama AS nama_dokter, d.spesialisasi, d.poli
  FROM konsultasi k JOIN dokter d ON k.dokter_id=d.id
  WHERE k.pasien_id=? ORDER BY k.created_at DESC LIMIT 3
");
$konsulTerakhir->execute([$pid]);
$riwayat = $konsulTerakhir->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Dashboard - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../includes/sidebar_pasien.php'; ?>
  <div class="main-content" style="background:#f0f9f7;">
    <div class="page-header">
      <h1>Dashboard</h1>
      <div class="header-right" style="font-size:13px;color:#6b7280;">
        📅 <?= date('l, d F Y') ?>
        <div class="avatar-sm" style="margin-left:10px;"><?= strtoupper(substr($_SESSION['nama'],0,2)) ?></div>
      </div>
    </div>
    <div class="page-content">
      <h2 style="font-size:22px;font-weight:700;color:#111827;margin-bottom:4px;">
        Selamat <?= date('H') < 12 ? 'pagi' : (date('H') < 17 ? 'siang' : 'malam') ?>, <?= htmlspecialchars(explode(' ',$_SESSION['nama'])[0]) ?>!
      </h2>
      <p style="color:#6b7280;font-size:13px;margin-bottom:22px;">Semoga Anda selalu sehat. Berikut ringkasan layanan kesehatan Anda.</p>

      <div class="stat-grid">
        <div class="stat-card"><div><div class="stat-num">0</div><div class="stat-label">Janji Hari Ini</div></div><div class="stat-icon">📋</div></div>
        <div class="stat-card"><div><div class="stat-num" style="color:#3b82f6;">–</div><div class="stat-label">Nomor Antrian</div></div><div class="stat-icon">🔢</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $tk ?></div><div class="stat-label">Total Kunjungan</div></div><div class="stat-icon">🏥</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $ca ?></div><div class="stat-label">Chat Aktif</div></div><div class="stat-icon">💬</div></div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <!-- Aksi Cepat -->
        <div class="card"><div class="card-body">
          <div class="card-title">Aksi Cepat</div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <a href="<?= BASE_URL ?>/pasien/daftar_konsultasi/tambah.php" class="btn btn-outline" style="justify-content:center;padding:14px;">📝 Daftar Konsultasi</a>
            <a href="<?= BASE_URL ?>/pasien/daftar_konsultasi/index.php"  class="btn btn-outline" style="justify-content:center;padding:14px;">📅 Riwayat Saya</a>
          </div>
        </div></div>

        <!-- Kunjungan Terakhir -->
        <div class="card"><div class="card-body">
          <div class="section-top">
            <div class="card-title" style="margin:0">Kunjungan Terakhir</div>
            <a href="<?= BASE_URL ?>/pasien/daftar_konsultasi/index.php" style="font-size:12px;color:#0d9488;">Lihat Semua →</a>
          </div>
          <?php foreach ($riwayat as $r): ?>
          <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f3f4f6;">
            <div style="display:flex;align-items:center;gap:10px;">
              <div style="width:36px;height:36px;background:#e6f7f2;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;">🏥</div>
              <div>
                <div style="font-weight:500;font-size:13px;"><?= htmlspecialchars($r['nama_dokter']) ?></div>
                <div style="color:#9ca3af;font-size:11px;"><?= date('d M Y',strtotime($r['tgl_konsultasi'])) ?> · <?= $r['spesialisasi'] ?> · <?= $r['jenis'] ?></div>
              </div>
            </div>
            <span class="badge <?= $r['status']==='Selesai'?'badge-teal':($r['status']==='Terverifikasi'?'badge-green':'badge-yellow') ?>">
              <?= $r['status'] ?>
            </span>
          </div>
          <?php endforeach; ?>
          <?php if (empty($riwayat)): ?><p style="color:#9ca3af;font-size:13px;text-align:center;padding:20px 0;">Belum ada riwayat kunjungan.</p><?php endif; ?>
        </div></div>
      </div>

      <!-- Data Kesehatan -->
      <?php if ($p): ?>
      <div class="card" style="margin-top:20px;"><div class="card-body">
        <div class="section-top">
          <div class="card-title" style="margin:0">Data Kesehatan</div>
          <span style="font-size:12px;color:#9ca3af;">Data dari profil Anda</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:8px;">
          <div style="background:#fef2f2;border-radius:10px;padding:14px;">
            <div style="font-size:11px;color:#ef4444;font-weight:600;margin-bottom:4px;">Golongan Darah</div>
            <div style="font-size:22px;font-weight:700;color:#111827;"><?= $p['gol_darah'] ?: '–' ?></div>
          </div>
          <div style="background:#f0fdf4;border-radius:10px;padding:14px;">
            <div style="font-size:11px;color:#16a34a;font-weight:600;margin-bottom:4px;">Jenis Kelamin</div>
            <div style="font-size:18px;font-weight:700;color:#111827;"><?= $p['jenis_kelamin'] ?></div>
          </div>
          <div style="background:#fefce8;border-radius:10px;padding:14px;">
            <div style="font-size:11px;color:#ca8a04;font-weight:600;margin-bottom:4px;">Metode Bayar</div>
            <div style="font-size:18px;font-weight:700;color:#111827;"><?= $p['metode_bayar'] ?></div>
          </div>
          <div style="background:#fdf4ff;border-radius:10px;padding:14px;">
            <div style="font-size:11px;color:#9333ea;font-weight:600;margin-bottom:4px;">Alergi</div>
            <div style="font-size:16px;font-weight:700;color:<?= $p['alergi'] ? '#dc2626' : '#9ca3af' ?>;"><?= $p['alergi'] ?: 'Tidak ada' ?></div>
          </div>
        </div>
      </div></div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>