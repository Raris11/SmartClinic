<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'data_pasien';

// Hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $pdo->prepare("DELETE FROM pasien WHERE id = ?")->execute([$_POST['hapus_id']]);
    header('Location: index.php?msg=hapus'); exit;
}

$msg = $_GET['msg'] ?? '';
$search = $_GET['q'] ?? '';
$query = "SELECT * FROM pasien WHERE nama LIKE ? OR nik LIKE ? OR no_rm LIKE ? ORDER BY id DESC";
$stmt  = $pdo->prepare($query);
$stmt->execute(["%$search%", "%$search%", "%$search%"]);
$pasiens = $stmt->fetchAll();

$total      = $pdo->query("SELECT COUNT(*) FROM pasien")->fetchColumn();
$aktifBulan = $pdo->query("SELECT COUNT(DISTINCT pasien_id) FROM konsultasi WHERE MONTH(created_at)=MONTH(NOW())")->fetchColumn();
$kunjHari   = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE DATE(tgl_konsultasi)=CURDATE()")->fetchColumn();
$baruHari   = $pdo->query("SELECT COUNT(*) FROM pasien WHERE DATE(created_at)=CURDATE()")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Data Pasien - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Data Pasien</h1>
      <div class="header-right">
        <div class="avatar-sm"><?= strtoupper(substr($_SESSION['nama'],0,2)) ?></div>
        <span style="font-size:14px;font-weight:600;"><?= htmlspecialchars($_SESSION['nama']) ?></span>
      </div>
    </div>

    <div class="page-content">
      <?php if ($msg === 'tambah'): ?><div class="alert alert-success">✅ Pasien berhasil ditambahkan.</div>
      <?php elseif ($msg === 'edit'): ?><div class="alert alert-success">✅ Data pasien berhasil diperbarui.</div>
      <?php elseif ($msg === 'hapus'): ?><div class="alert alert-success">✅ Pasien berhasil dihapus.</div>
      <?php endif; ?>

      <div class="stat-grid">
        <div class="stat-card"><div><div class="stat-num"><?= number_format($total) ?></div><div class="stat-label">Total Pasien Terdaftar</div></div><div class="stat-icon">👤</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $aktifBulan ?></div><div class="stat-label">Pasien Aktif Bulan Ini</div></div><div class="stat-icon">📅</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $kunjHari ?></div><div class="stat-label">Kunjungan Hari Ini</div></div><div class="stat-icon">🏥</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $baruHari ?></div><div class="stat-label">Pasien Baru Hari Ini</div></div><div class="stat-icon">🆕</div></div>
      </div>

      <div class="card">
        <div class="card-body">
          <div class="section-top">
            <h2 style="font-size:16px;font-weight:700;">Data Pasien</h2>
            <div style="display:flex;gap:10px;align-items:center;">
              <form method="GET" style="display:flex;gap:8px;">
                <input name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama / NIK..."
                  class="form-control" style="width:220px;padding:7px 12px;">
                <button type="submit" class="btn btn-outline btn-sm">Cari</button>
              </form>
              <a href="tambah.php" class="btn btn-primary">+ Tambah Pasien Baru</a>
            </div>
          </div>

          <table>
            <thead>
              <tr><th>No. RM</th><th>Nama Pasien</th><th>NIK</th><th>Tgl Lahir / Usia</th><th>No. HP</th><th>Pembayaran</th><th>Kunjungan Terakhir</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pasiens as $p):
              $tglLahir = new DateTime($p['tgl_lahir']);
              $usia = $tglLahir->diff(new DateTime())->y;
              $lastKunjungan = $pdo->prepare("SELECT MAX(tgl_konsultasi) FROM konsultasi WHERE pasien_id=?");
              $lastKunjungan->execute([$p['id']]);
              $lastKunj = $lastKunjungan->fetchColumn();
            ?>
            <tr>
              <td><a href="#" style="color:#0d9488;font-weight:600;"><?= $p['no_rm'] ?></a></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div style="width:30px;height:30px;border-radius:50%;background:#e6f7f2;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#0d9488;">
                    <?= strtoupper(substr($p['nama'],0,2)) ?>
                  </div>
                  <div>
                    <div style="font-weight:500;"><?= htmlspecialchars($p['nama']) ?></div>
                    <?php if ($p['alergi']): ?><span class="badge badge-red" style="font-size:10px;">⚠ <?= htmlspecialchars($p['alergi']) ?></span><?php endif; ?>
                  </div>
                </div>
              </td>
              <td><?= $p['nik'] ?></td>
              <td><?= date('d M Y', strtotime($p['tgl_lahir'])) ?><br><small style="color:#9ca3af"><?= $usia ?> thn</small></td>
              <td><?= $p['no_hp'] ?></td>
              <td>
                <?php $cls = ['BPJS'=>'badge-teal','Asuransi'=>'badge-blue','Umum'=>'badge-gray']; ?>
                <span class="badge <?= $cls[$p['metode_bayar']] ?? 'badge-gray' ?>"><?= $p['metode_bayar'] ?></span>
              </td>
              <td><?= $lastKunj ? date('d M Y', strtotime($lastKunj)) : '-' ?></td>
              <td>
                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-teal btn-sm">Edit</a>
                <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Hapus pasien <?= htmlspecialchars(addslashes($p['nama'])) ?>?')">
                  <input type="hidden" name="hapus_id" value="<?= $p['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pasiens)): ?>
            <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:30px;">Tidak ada data pasien.</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>