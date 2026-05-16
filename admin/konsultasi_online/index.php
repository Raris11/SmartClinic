<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'konsultasi_online';

// Verifikasi / Tolak
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $kid    = (int)$_POST['konsul_id'];
    $status = $_POST['aksi'] === 'verifikasi' ? 'Terverifikasi' : 'Ditolak';
    $pdo->prepare("UPDATE konsultasi SET status=? WHERE id=?")->execute([$status, $kid]);
    header('Location: index.php?msg='.$_POST['aksi']); exit;
}

$msg = $_GET['msg'] ?? '';
$filter = $_GET['status'] ?? '';
$where  = $filter ? "WHERE k.status = '$filter'" : '';

$konsultasi = $pdo->query("
  SELECT k.*, p.nama AS nama_pasien, p.no_rm,
         d.nama AS nama_dokter, d.poli, d.ruangan
  FROM konsultasi k
  JOIN pasien p ON k.pasien_id = p.id
  JOIN dokter  d ON k.dokter_id = d.id
  $where
  ORDER BY k.created_at DESC
")->fetchAll();

$statCounts = $pdo->query("
  SELECT status, COUNT(*) AS cnt FROM konsultasi GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$menunggu    = $statCounts['Menunggu']    ?? 0;
$terverif    = $pdo->query("SELECT COUNT(*) FROM konsultasi WHERE DATE(created_at)=CURDATE() AND status='Terverifikasi'")->fetchColumn();
$berlangsung = $statCounts['Berlangsung'] ?? 0;
$ditolak     = $statCounts['Ditolak']     ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Konsultasi Online - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Konsultasi Online</h1>
      <div class="header-right">
        <div class="avatar-sm"><?= strtoupper(substr($_SESSION['nama'],0,2)) ?></div>
        <span style="font-size:14px;font-weight:600;"><?= htmlspecialchars($_SESSION['nama']) ?></span>
      </div>
    </div>
    <div class="page-content">
      <?php if ($msg==='verifikasi'): ?><div class="alert alert-success">✅ Konsultasi berhasil diverifikasi.</div>
      <?php elseif ($msg==='tolak'): ?><div class="alert alert-danger">❌ Konsultasi telah ditolak.</div>
      <?php endif; ?>

      <?php if ($menunggu > 0): ?>
      <div class="notif-banner">🔔 <?= $menunggu ?> Bukti Pembayaran Menunggu Verifikasi</div>
      <?php endif; ?>

      <div class="stat-grid">
        <div class="stat-card"><div><div class="stat-num"><?= $menunggu ?></div><div class="stat-label">Menunggu Verifikasi</div></div><div class="stat-icon">⏳</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $terverif ?></div><div class="stat-label">Terverifikasi Hari Ini</div></div><div class="stat-icon">✅</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $berlangsung ?></div><div class="stat-label">Sesi Berlangsung</div></div><div class="stat-icon">🔴</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= $ditolak ?></div><div class="stat-label">Ditolak / Tidak Valid</div></div><div class="stat-icon">❌</div></div>
      </div>

      <!-- Filter -->
      <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
        <?php foreach ([''=>'Semua','Menunggu'=>'Menunggu','Terverifikasi'=>'Terverifikasi','Ditolak'=>'Ditolak','Berlangsung'=>'Berlangsung','Selesai'=>'Selesai'] as $val=>$lab): ?>
        <a href="?status=<?= $val ?>" class="btn btn-sm <?= $filter===$val ? 'btn-primary' : 'btn-outline' ?>"><?= $lab ?></a>
        <?php endforeach; ?>
      </div>

      <div class="card"><div class="card-body">
        <table>
          <thead><tr>
            <th>ID</th><th>Pasien</th><th>Dokter</th><th>Tgl Konsultasi</th>
            <th>Metode Bayar</th><th>Nominal</th><th>Status</th><th>Aksi</th>
          </tr></thead>
          <tbody>
          <?php foreach ($konsultasi as $k): ?>
          <tr>
            <td><code style="background:#f3f4f6;padding:2px 6px;border-radius:4px;">#<?= $k['kode_konsul'] ?></code></td>
            <td>
              <div style="font-weight:500;"><?= htmlspecialchars($k['nama_pasien']) ?></div>
              <small style="color:#9ca3af;">RM: <?= $k['no_rm'] ?></small>
            </td>
            <td>
              <?= htmlspecialchars($k['nama_dokter']) ?><br>
              <small style="color:#9ca3af;"><?= $k['poli'] ?> · <?= $k['ruangan'] ?></small>
            </td>
            <td>
              <span style="background:#dbeafe;color:#1e40af;padding:3px 8px;border-radius:12px;font-size:12px;">
                <?= date('d M Y', strtotime($k['tgl_konsultasi'])) ?>
              </span>
            </td>
            <td>
              <span style="background:#ede9fe;color:#5b21b6;padding:3px 8px;border-radius:12px;font-size:12px;">
                <?= $k['metode_bayar'] ?>
              </span>
            </td>
            <td style="font-weight:600;"><?= number_format($k['nominal'],0,',','.') ?></td>
            <td>
              <?php
              $cls = ['Menunggu'=>'badge-yellow','Terverifikasi'=>'badge-green','Ditolak'=>'badge-red','Berlangsung'=>'badge-blue','Selesai'=>'badge-teal'];
              echo '<span class="badge '.($cls[$k['status']]??'badge-gray').'">'.$k['status'].'</span>';
              ?>
            </td>
            <td>
              <?php if ($k['status'] === 'Menunggu'): ?>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="konsul_id" value="<?= $k['id'] ?>">
                <button name="aksi" value="verifikasi" type="submit" class="btn btn-teal btn-sm">Verifikasi</button>
                <button name="aksi" value="tolak" type="submit" class="btn btn-danger btn-sm"
                  onclick="return confirm('Tolak konsultasi ini?')">Tolak</button>
              </form>
              <?php else: ?>
              <span style="color:#9ca3af;font-size:12px;">—</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($konsultasi)): ?>
          <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:30px;">Tidak ada data konsultasi.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div></div>
    </div>
  </div>
</div>
</body>
</html>