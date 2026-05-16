<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'data_pasien';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM pasien WHERE id = ?");
$stmt->execute([$id]);
$pasien = $stmt->fetch();
if (!$pasien) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $nik      = trim($_POST['nik']);
    $tgl      = $_POST['tgl_lahir'];
    $jk       = $_POST['jenis_kelamin'];
    $gol      = $_POST['gol_darah'];
    $alamat   = trim($_POST['alamat']);
    $kota     = trim($_POST['kota']);
    $provinsi = trim($_POST['provinsi']);
    $kodepos  = trim($_POST['kode_pos']);
    $nohp     = trim($_POST['no_hp']);
    $bayar    = $_POST['metode_bayar'];
    $bpjs     = trim($_POST['no_bpjs'] ?? '');
    $alergi   = trim($_POST['alergi'] ?? '');

    if (!$nama) $errors[] = 'Nama wajib diisi.';
    if (strlen($nik) !== 16) $errors[] = 'NIK harus 16 digit.';

    $cek = $pdo->prepare("SELECT id FROM pasien WHERE nik = ? AND id != ?");
    $cek->execute([$nik, $id]);
    if ($cek->fetch()) $errors[] = 'NIK sudah digunakan pasien lain.';

    if (empty($errors)) {
        $upd = $pdo->prepare("UPDATE pasien SET nama=?,nik=?,tgl_lahir=?,jenis_kelamin=?,gol_darah=?,
            alamat=?,kota=?,provinsi=?,kode_pos=?,no_hp=?,metode_bayar=?,no_bpjs=?,alergi=? WHERE id=?");
        $upd->execute([$nama,$nik,$tgl,$jk,$gol,$alamat,$kota,$provinsi,$kodepos,$nohp,$bayar,$bpjs,$alergi,$id]);
        header('Location: index.php?msg=edit'); exit;
    }
    // repopulate
    $pasien = array_merge($pasien, $_POST);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Edit Pasien - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Edit Pasien — <?= htmlspecialchars($pasien['nama']) ?></h1>
      <div class="header-right"><a href="index.php" class="btn btn-outline btn-sm">← Kembali</a></div>
    </div>
    <div class="page-content">
      <?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', $errors) ?></div><?php endif; ?>
      <div class="card"><div class="card-body">
        <form method="POST">
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">Nama Lengkap *</label>
              <input name="nama" class="form-control" value="<?= htmlspecialchars($pasien['nama']) ?>" required></div>
            <div class="form-group"><label class="form-label">NIK *</label>
              <input name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($pasien['nik']) ?>" required></div>
          </div>
          <div class="form-grid-3">
            <div class="form-group"><label class="form-label">Tanggal Lahir</label>
              <input type="date" name="tgl_lahir" class="form-control" value="<?= $pasien['tgl_lahir'] ?>"></div>
            <div class="form-group"><label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-control">
                <option value="Laki-laki" <?= $pasien['jenis_kelamin']==='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                <option value="Perempuan"  <?= $pasien['jenis_kelamin']==='Perempuan' ?'selected':'' ?>>Perempuan</option>
              </select></div>
            <div class="form-group"><label class="form-label">Golongan Darah</label>
              <select name="gol_darah" class="form-control">
                <?php foreach (['A','A+','A-','B','B+','B-','O','O+','O-','AB','AB+','AB-'] as $g): ?>
                <option value="<?= $g ?>" <?= $pasien['gol_darah']===$g?'selected':'' ?>><?= $g ?></option>
                <?php endforeach; ?>
              </select></div>
          </div>
          <div class="form-group"><label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($pasien['alamat']) ?></textarea></div>
          <div class="form-grid-3">
            <div class="form-group"><label class="form-label">Kota</label>
              <input name="kota" class="form-control" value="<?= htmlspecialchars($pasien['kota']) ?>"></div>
            <div class="form-group"><label class="form-label">Provinsi</label>
              <input name="provinsi" class="form-control" value="<?= htmlspecialchars($pasien['provinsi']) ?>"></div>
            <div class="form-group"><label class="form-label">Kode Pos</label>
              <input name="kode_pos" class="form-control" value="<?= htmlspecialchars($pasien['kode_pos']) ?>"></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">No. HP</label>
              <input name="no_hp" class="form-control" value="<?= htmlspecialchars($pasien['no_hp']) ?>"></div>
            <div class="form-group"><label class="form-label">Metode Bayar</label>
              <select name="metode_bayar" class="form-control">
                <?php foreach (['BPJS','Asuransi','Umum'] as $b): ?>
                <option value="<?= $b ?>" <?= $pasien['metode_bayar']===$b?'selected':'' ?>><?= $b ?></option>
                <?php endforeach; ?>
              </select></div>
          </div>
          <div class="form-grid-2">
            <div class="form-group"><label class="form-label">No. BPJS</label>
              <input name="no_bpjs" class="form-control" value="<?= htmlspecialchars($pasien['no_bpjs']) ?>"></div>
            <div class="form-group"><label class="form-label">Alergi</label>
              <input name="alergi" class="form-control" value="<?= htmlspecialchars($pasien['alergi']) ?>"></div>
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