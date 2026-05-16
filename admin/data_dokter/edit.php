<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'data_dokter';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM dokter WHERE id=?");
$stmt->execute([$id]);
$dokter = $stmt->fetch();
if (!$dokter) { header('Location: index.php'); exit; }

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

    if (empty($errors)) {
        $pdo->prepare("UPDATE dokter SET nama=?,spesialisasi=?,poli=?,ruangan=?,jam_mulai=?,jam_selesai=?,kuota=? WHERE id=?")
            ->execute([$nama,$sp,$poli,$ruang,$jm,$js,$kuota,$id]);
        header('Location: index.php?msg=edit'); exit;
    }
    $dokter = array_merge($dokter, $_POST);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Edit Dokter - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Edit Dokter</h1>
      <div class="header-right"><a href="index.php" class="btn btn-outline btn-sm">← Kembali</a></div>
    </div>
    <div class="page-content">
      <?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>',$errors) ?></div><?php endif; ?>
      <div class="card"><div class="card-body">
        <form method="POST">
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">Nama Dokter *</label>
              <input name="nama" class="form-control" value="<?= htmlspecialchars($dokter['nama']) ?>" required></div>
            <div class="form-group"><label class="form-label">Spesialisasi</label>
              <input name="spesialisasi" class="form-control" value="<?= htmlspecialchars($dokter['spesialisasi']) ?>"></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">Poli</label>
              <input name="poli" class="form-control" value="<?= htmlspecialchars($dokter['poli']) ?>"></div>
            <div class="form-group"><label class="form-label">Ruangan</label>
              <input name="ruangan" class="form-control" value="<?= htmlspecialchars($dokter['ruangan']) ?>"></div>
          </div>
          <div class="form-grid-3">
            <div class="form-group"><label class="form-label">Jam Mulai</label>
              <input type="time" name="jam_mulai" class="form-control" value="<?= substr($dokter['jam_mulai'],0,5) ?>"></div>
            <div class="form-group"><label class="form-label">Jam Selesai</label>
              <input type="time" name="jam_selesai" class="form-control" value="<?= substr($dokter['jam_selesai'],0,5) ?>"></div>
            <div class="form-group"><label class="form-label">Kuota Harian</label>
              <input type="number" name="kuota" class="form-control" value="<?= $dokter['kuota'] ?>"></div>
          </div>
          <div style="display:flex;gap:10px;">
            <a href="index.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div></div>
    </div>
  </div>
</div>
</body>
</html>