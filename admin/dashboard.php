<?php
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/auth.php';
cekAdmin();
$activePage = 'dashboard';

$totalPasien  = $pdo->query("SELECT COUNT(*) FROM pasien")->fetchColumn();
$totalDokter  = $pdo->query("SELECT COUNT(*) FROM dokter")->fetchColumn();
$totalKonsul  = $pdo->query("SELECT COUNT(*) FROM konsultasi")->fetchColumn();
$menunggu     = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE status='Menunggu'")->fetchColumn();
$verif        = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE DATE(created_at)=CURDATE() AND status='Terverifikasi'")->fetchColumn();
$berlangsung  = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE status='Berlangsung'")->fetchColumn();
$ditolak      = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE status='Ditolak'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dashboard - SmartClinic Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Dashboard</h1>
      <div class="header-right">
        <div class="avatar-sm"><?= strtoupper(substr($_SESSION['nama'],0,2)) ?></div>
        <span style="font-size:14px;font-weight:600;"><?= htmlspecialchars($_SESSION['nama']) ?></span>
      </div>
    </div>
    <div class="page-content">
      <div class="stat-grid">
        <div class="stat-card">
          <div><div class="stat-num"><?= $totalPasien ?></div><div class="stat-label">Total Pasien</div></div>
          <div class="stat-icon">👤</div>
        </div>
        <div class="stat-card">
          <div><div class="stat-num"><?= $totalDokter ?></div><div class="stat-label">Total Dokter</div></div>
          <div class="stat-icon">🩺</div>
        </div>
        <div class="stat-card">
          <div><div class="stat-num"><?= $totalKonsul ?></div><div class="stat-label">Total Konsultasi</div></div>
          <div class="stat-icon">📋</div>
        </div>
        <div class="stat-card">
          <div><div class="stat-num"><?= $menunggu ?></div><div class="stat-label">Menunggu Verifikasi</div></div>
          <div class="stat-icon">⏳</div>
        </div>
      </div>

      <?php if ($menunggu > 0): ?>
      <div class="notif-banner">🔔 <?= $menunggu ?> Bukti Pembayaran Menunggu Verifikasi</div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <div class="section-top">
            <div class="card-title" style="margin:0">Konsultasi Terbaru</div>
            <a href="<?= BASE_URL ?>/admin/konsultasi_online/index.php" class="btn btn-outline btn-sm">Lihat Semua</a>
          </div>
          <?php
          $konsultasi = $pdo->query("
            SELECT k.*, p.nama AS nama_pasien, d.nama AS nama_dokter, d.poli
            FROM konsultasi k
            JOIN pasien p ON k.pasien_id = p.id
            JOIN dokter d ON k.dokter_id = d.id
            ORDER BY k.created_at DESC LIMIT 5
          ")->fetchAll();
          ?>
          <table>
            <thead><tr>
              <th>Kode</th><th>Pasien</th><th>Dokter</th><th>Tgl</th><th>Status</th>
            </tr></thead>
            <tbody>
            <?php foreach ($konsultasi as $k): ?>
            <tr>
              <td><code><?= $k['kode_konsul'] ?></code></td>
              <td><?= htmlspecialchars($k['nama_pasien']) ?></td>
              <td><?= htmlspecialchars($k['nama_dokter']) ?><br><small style="color:#9ca3af"><?= $k['poli'] ?></small></td>
              <td><?= date('d M Y', strtotime($k['tgl_konsultasi'])) ?></td>
              <td>
                <?php
                $cls = ['Menunggu'=>'badge-yellow','Terverifikasi'=>'badge-green','Ditolak'=>'badge-red','Selesai'=>'badge-teal','Berlangsung'=>'badge-blue'];
                echo '<span class="badge '.($cls[$k['status']]??'badge-gray').'">'.$k['status'].'</span>';
                ?>
              </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>