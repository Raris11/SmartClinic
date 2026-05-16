<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'data_pasien';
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

    // Cek duplikat NIK
    $cek = $pdo->prepare("SELECT id FROM pasien WHERE nik = ?");
    $cek->execute([$nik]);
    if ($cek->fetch()) $errors[] = 'NIK sudah terdaftar.';

    if (empty($errors)) {
        // Generate no_rm
        $lastRM = $pdo->query("SELECT no_rm FROM pasien ORDER BY id DESC LIMIT 1")->fetchColumn();
        $newRM  = str_pad((intval($lastRM) + 1), 3, '0', STR_PAD_LEFT);

        $stmt = $pdo->prepare("INSERT INTO pasien 
            (no_rm,nama,nik,tgl_lahir,jenis_kelamin,gol_darah,alamat,kota,provinsi,kode_pos,no_hp,metode_bayar,no_bpjs,alergi)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$newRM,$nama,$nik,$tgl,$jk,$gol,$alamat,$kota,$provinsi,$kodepos,$nohp,$bayar,$bpjs,$alergi]);
        header('Location: index.php?msg=tambah'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Tambah Pasien - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Tambah Pasien Baru</h1>
      <div class="header-right">
        <a href="index.php" class="btn btn-outline btn-sm">← Kembali</a>
      </div>
    </div>
    <div class="page-content">
      <?php if ($errors): ?>
      <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body">
          <form method="POST">
            <h3 style="font-weight:600;margin-bottom:16px;color:#374151;">Data Diri Pasien</h3>
            <div class="form-grid-2">
              <div class="form-group">
                <label class="form-label">Nama Lengkap (sesuai KTP) *</label>
                <input name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama']??'') ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">NIK (16 digit) *</label>
                <input name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($_POST['nik']??'') ?>" required>
              </div>
            </div>
            <div class="form-grid-3">
              <div class="form-group">
                <label class="form-label">Tanggal Lahir *</label>
                <input type="date" name="tgl_lahir" class="form-control" value="<?= $_POST['tgl_lahir']??'' ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Jenis Kelamin *</label>
                <select name="jenis_kelamin" class="form-control" required>
                  <option value="">-- Pilih --</option>
                  <option value="Laki-laki" <?= ($_POST['jenis_kelamin']??'')==='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                  <option value="Perempuan" <?= ($_POST['jenis_kelamin']??'')==='Perempuan'?'selected':'' ?>>Perempuan</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Golongan Darah</label>
                <select name="gol_darah" class="form-control">
                  <option value="">-- Pilih --</option>
                  <?php foreach (['A','A+','A-','B','B+','B-','O','O+','O-','AB','AB+','AB-'] as $g): ?>
                  <option value="<?= $g ?>" <?= ($_POST['gol_darah']??'')===$g?'selected':'' ?>><?= $g ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($_POST['alamat']??'') ?></textarea>
            </div>
            <div class="form-grid-3">
              <div class="form-group">
                <label class="form-label">Kota / Kabupaten</label>
                <input name="kota" class="form-control" value="<?= htmlspecialchars($_POST['kota']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Provinsi</label>
                <input name="provinsi" class="form-control" value="<?= htmlspecialchars($_POST['provinsi']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Kode Pos</label>
                <input name="kode_pos" class="form-control" value="<?= htmlspecialchars($_POST['kode_pos']??'') ?>">
              </div>
            </div>
            <div class="form-grid-2">
              <div class="form-group">
                <label class="form-label">No. HP</label>
                <input name="no_hp" class="form-control" value="<?= htmlspecialchars($_POST['no_hp']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode_bayar" class="form-control">
                  <option value="BPJS">BPJS</option>
                  <option value="Asuransi">Asuransi</option>
                  <option value="Umum">Umum</option>
                </select>
              </div>
            </div>
            <div class="form-grid-2">
              <div class="form-group">
                <label class="form-label">No. Kartu BPJS</label>
                <input name="no_bpjs" class="form-control" value="<?= htmlspecialchars($_POST['no_bpjs']??'') ?>">
              </div>
              <div class="form-group">
                <label class="form-label">Alergi</label>
                <input name="alergi" class="form-control" placeholder="Contoh: Penicillin, Aspirin" value="<?= htmlspecialchars($_POST['alergi']??'') ?>">
              </div>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px;">
              <a href="index.php" class="btn btn-outline">Batal</a>
              <button type="submit" class="btn btn-primary">Simpan Pasien</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>