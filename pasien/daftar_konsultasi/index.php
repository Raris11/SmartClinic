<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekPasien();
$activePage = 'daftar_konsultasi';
$pid = $_SESSION['pasien_id'];

// Hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $cek = $pdo->prepare("SELECT id FROM konsultasi WHERE id=? AND pasien_id=? AND status='Menunggu'");
    $cek->execute([$_POST['hapus_id'], $pid]);
    if ($cek->fetch()) {
        $pdo->prepare("DELETE FROM konsultasi WHERE id=?")->execute([$_POST['hapus_id']]);
        header('Location: index.php?msg=hapus'); exit;
    }
    header('Location: index.php?msg=gagal'); exit;
}

$msg    = $_GET['msg'] ?? '';
$filter = $_GET['status'] ?? '';
$where  = "WHERE k.pasien_id = $pid" . ($filter ? " AND k.status='$filter'" : '');

$konsultasi = $pdo->query("
  SELECT k.*, d.nama AS nama_dokter, d.spesialisasi, d.poli, d.ruangan
  FROM konsultasi k JOIN dokter d ON k.dokter_id = d.id
  $where ORDER BY k.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Daftar Konsultasi - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_pasien.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Riwayat Konsultasi</h1>
      <div class="header-right">
        <a href="tambah.php" class="btn btn-primary">+ Daftar Konsultasi Baru</a>
      </div>
    </div>
    <div class="page-content">
      <?php if ($msg==='hapus'): ?><div class="alert alert-success">✅ Konsultasi berhasil dibatalkan.</div>
      <?php elseif ($msg==='daftar'): ?><div class="alert alert-success">✅ Pendaftaran konsultasi berhasil! Silakan tunggu konfirmasi.</div>
      <?php elseif ($msg==='gagal'): ?><div class="alert alert-danger">❌ Tidak bisa membatalkan konsultasi yang sudah diproses.</div>
      <?php endif; ?>

      <!-- Filter -->
      <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
        <?php foreach ([''=>'Semua','Menunggu'=>'Menunggu','Terverifikasi'=>'Terverifikasi','Berlangsung'=>'Berlangsung','Selesai'=>'Selesai','Ditolak'=>'Ditolak'] as $v=>$l): ?>
        <a href="?status=<?= $v ?>" class="btn btn-sm <?= $filter===$v?'btn-primary':'btn-outline' ?>"><?= $l ?></a>
        <?php endforeach; ?>
      </div>

      <div class="card"><div class="card-body">
        <?php if (empty($konsultasi)): ?>
        <div style="text-align:center;padding:40px;color:#9ca3af;">
          <div style="font-size:40px;margin-bottom:10px;">📋</div>
          <p>Belum ada riwayat konsultasi.</p>
          <a href="tambah.php" class="btn btn-primary" style="margin-top:10px;">Daftar Konsultasi Sekarang</a>
        </div>
        <?php else: ?>
        <table>
          <thead><tr>
            <th>Kode</th><th>Dokter</th><th>Jenis</th><th>Tgl Konsultasi</th>
            <th>Metode Bayar</th><th>Nominal</th><th>Status</th><th>Aksi</th>
          </tr></thead>
          <tbody>
          <?php foreach ($konsultasi as $k): ?>
          <tr>
            <td><code style="background:#f3f4f6;padding:2px 6px;border-radius:4px;">#<?= $k['kode_konsul'] ?></code></td>
            <td>
              <div style="font-weight:500;"><?= htmlspecialchars($k['nama_dokter']) ?></div>
              <small style="color:#9ca3af;"><?= $k['poli'] ?> · <?= $k['ruangan'] ?></small>
            </td>
            <td><span class="badge <?= $k['jenis']==='Online'?'badge-blue':'badge-gray' ?>"><?= $k['jenis'] ?></span></td>
            <td><?= date('d M Y', strtotime($k['tgl_konsultasi'])) ?></td>
            <td><?= $k['metode_bayar'] ?></td>
            <td style="font-weight:600;">Rp <?= number_format($k['nominal'],0,',','.') ?></td>
            <td>
              <?php
              $cls = ['Menunggu'=>'badge-yellow','Terverifikasi'=>'badge-green','Ditolak'=>'badge-red','Berlangsung'=>'badge-blue','Selesai'=>'badge-teal'];
              echo '<span class="badge '.($cls[$k['status']]??'badge-gray').'">'.$k['status'].'</span>';
              ?>
            </td>
            <td>
              <?php if ($k['status'] === 'Menunggu'): ?>
              <form method="POST" style="display:inline;"
                onsubmit="return confirm('Batalkan konsultasi ini?')">
                <input type="hidden" name="hapus_id" value="<?= $k['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
              </form>
              <?php else: ?>
              <span style="font-size:12px;color:#9ca3af;">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div></div>
    </div>
  </div>
</div>
</body>
</html>