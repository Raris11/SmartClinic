<?php
$activePage = $activePage ?? '';
// Ambil data pasien
$stmtP = $pdo->prepare("SELECT * FROM pasien WHERE id = ?");
$stmtP->execute([$_SESSION['pasien_id']]);
$profilePasien = $stmtP->fetch();
?>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-name">SmartClinic</div>
    <div class="brand-sub">Portal Pasien Digital</div>
  </div>

  <div class="sidebar-user">
    <div class="avatar"><?= strtoupper(substr($_SESSION['nama'],0,2)) ?></div>
    <div class="user-info">
      <div class="name"><?= htmlspecialchars($_SESSION['nama']) ?></div>
      <div class="email">RM: <?= $profilePasien['no_rm'] ?? '-' ?> &nbsp; <span style="color:#4dd9ac;font-size:10px;">● Aktif</span></div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <a href="<?= BASE_URL ?>/pasien/dashboard.php"                       class="<?= $activePage==='dashboard'           ?'active':'' ?>">Dashboard</a>
    <a href="<?= BASE_URL ?>/pasien/daftar_konsultasi/index.php"         class="<?= $activePage==='daftar_konsultasi'   ?'active':'' ?>">Daftar Konsultasi</a>
    <a href="<?= BASE_URL ?>/pasien/daftar_konsultasi/tambah.php"        class="<?= $activePage==='konsultasi_online'   ?'active':'' ?>">Konsultasi Online</a>
    <a href="<?= BASE_URL ?>/pasien/daftar_konsultasi/index.php"         class="<?= $activePage==='riwayat'             ?'active':'' ?>">Riwayat Konsultasi</a>
  </nav>

  <div class="sidebar-bottom">
    <a href="<?= BASE_URL ?>/logout.php">⬅ Keluar</a>
  </div>
</div>