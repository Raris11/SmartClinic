<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'data_dokter';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama']);
    $sp    = trim($_POST['spesialisasi']);
    $poli  = trim($_POST['poli']);
    $ruang = trim($_POST['ruangan']);
    $jm    = $_POST['jam_mulai'];
    $js    = $_POST['jam_selesai'];
    $kuota = (int)$_POST['kuota'];

    if (!$nama) $errors[] = 'Nama dokter wajib diisi.';
    if (!$sp)   $errors[] = 'Spesialisasi wajib diisi.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO dokter (nama,spesialisasi,poli,ruangan,jam_mulai,jam_selesai,kuota) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$nama,$sp,$poli,$ruang,$jm,$js,$kuota]);
        header('Location: index.php?msg=tambah'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Tambah Dokter - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Tambah Dokter Baru</h1>
      <div class="header-right"><a href="index.php" class="btn btn-outline btn-sm">← Kembali</a></div>
    </div>
    <div class="page-content">
      <?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>',$errors) ?></div><?php endif; ?>
      <div class="card"><div class="card-body">
        <form method="POST">
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">Nama Dokter *</label>
              <input name="nama" class="form-control" placeholder="dr. Nama Dokter" value="<?= htmlspecialchars($_POST['nama']??'') ?>" required></div>
            <div class="form-group"><label class="form-label">Spesialisasi *</label>
              <input name="spesialisasi" class="form-control" placeholder="Dokter Umum / Spesialis..." value="<?= htmlspecialchars($_POST['spesialisasi']??'') ?>" required></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">Poli</label>
              <input name="poli" class="form-control" placeholder="Poli Umum" value="<?= htmlspecialchars($_POST['poli']??'') ?>"></div>
            <div class="form-group"><label class="form-label">Ruangan</label>
              <input name="ruangan" class="form-control" placeholder="Ruang 1" value="<?= htmlspecialchars($_POST['ruangan']??'') ?>"></div>
          </div>
          <div class="form-grid-3">
            <div class="form-group"><label class="form-label">Jam Mulai</label>
              <input type="time" name="jam_mulai" class="form-control" value="<?= $_POST['jam_mulai']??'08:00' ?>"></div>
            <div class="form-group"><label class="form-label">Jam Selesai</label>
              <input type="time" name="jam_selesai" class="form-control" value="<?= $_POST['jam_selesai']??'14:00' ?>"></div>
            <div class="form-group"><label class="form-label">Kuota Harian</label>
              <input type="number" name="kuota" class="form-control" value="<?= $_POST['kuota']??'20' ?>" min="1" max="100"></div>
          </div>
          <div style="display:flex;gap:10px;">
            <a href="index.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Dokter</button>
          </div>
        </form>
      </div></div>
    </div>
  </div>
</div>
</body>
</html>