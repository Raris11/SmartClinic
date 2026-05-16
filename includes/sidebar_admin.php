<?php
// $activePage = 'dashboard'|'data_pasien'|'data_dokter'|'konsultasi_online'
$activePage = $activePage ?? '';
?>
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-name">SMARTCLINIC</div>
    <div class="brand-sub">Panel Administrator</div>
  </div>

  <nav class="sidebar-nav">
    <a href="<?= BASE_URL ?>/admin/dashboard.php"           class="<?= $activePage==='dashboard'          ? 'active':'' ?>">Dashboard</a>
    <a href="<?= BASE_URL ?>/admin/data_pasien/index.php"   class="<?= $activePage==='data_pasien'        ? 'active':'' ?>">Data Pasien</a>
    <a href="<?= BASE_URL ?>/admin/data_dokter/index.php"   class="<?= $activePage==='data_dokter'        ? 'active':'' ?>">Data Dokter</a>
    <a href="<?= BASE_URL ?>/admin/konsultasi_online/index.php" class="<?= $activePage==='konsultasi_online' ? 'active':'' ?>">Konsultasi Online</a>
  </nav>

  <div class="sidebar-bottom">
    <div class="sidebar-user" style="padding:0 0 12px 0; border:none;">
      <div class="avatar" style="width:34px;height:34px;border-radius:50%;background:#1a6b5a;display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:700;flex-shrink:0;">
        <?= strtoupper(substr($_SESSION['nama'],0,2)) ?>
      </div>
      <div class="user-info">
        <div style="color:#fff;font-size:12px;font-weight:600;"><?= htmlspecialchars($_SESSION['nama']) ?></div>
        <div style="color:rgba(255,255,255,.45);font-size:10px;">admin@smartclinic.id</div>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/logout.php">⬅ Keluar</a>
  </div>
</div>