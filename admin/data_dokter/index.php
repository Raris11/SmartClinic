<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekAdmin();
$activePage = 'data_dokter';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $pdo->prepare("DELETE FROM dokter WHERE id=?")->execute([$_POST['hapus_id']]);
    header('Location: index.php?msg=hapus'); exit;
}

$msg    = $_GET['msg'] ?? '';
$search = $_GET['q'] ?? '';
$stmt   = $pdo->prepare("SELECT * FROM dokter WHERE nama LIKE ? OR spesialisasi LIKE ? OR poli LIKE ? ORDER BY id DESC");
$stmt->execute(["%$search%","%$search%","%$search%"]);
$dokters = $stmt->fetchAll();
$totalDokter = $pdo->query("SELECT COUNT(*) FROM dokter")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Data Dokter - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Data Dokter</h1>
      <div class="header-right">
        <div class="avatar-sm"><?= strtoupper(substr($_SESSION['nama'],0,2)) ?></div>
        <span style="font-size:14px;font-weight:600;"><?= htmlspecialchars($_SESSION['nama']) ?></span>
      </div>
    </div>
    <div class="page-content">
      <?php if ($msg==='tambah'): ?><div class="alert alert-success">✅ Dokter berhasil ditambahkan.</div>
      <?php elseif ($msg==='edit'): ?><div class="alert alert-success">✅ Data dokter berhasil diperbarui.</div>
      <?php elseif ($msg==='hapus'): ?><div class="alert alert-success">✅ Dokter berhasil dihapus.</div>
      <?php endif; ?>

      <div class="stat-grid" style="grid-template-columns:repeat(2,1fr);">
        <div class="stat-card"><div><div class="stat-num"><?= $totalDokter ?></div><div class="stat-label">Total Dokter Terdaftar</div></div><div class="stat-icon">🩺</div></div>
        <div class="stat-card"><div><div class="stat-num"><?= count(array_unique(array_column($dokters,'poli'))) ?></div><div class="stat-label">Total Poli Aktif</div></div><div class="stat-icon">🏥</div></div>
      </div>

      <div class="card"><div class="card-body">
        <div class="section-top">
          <h2 style="font-size:16px;font-weight:700;">Daftar Dokter</h2>
          <div style="display:flex;gap:10px;align-items:center;">
            <form method="GET" style="display:flex;gap:8px;">
              <input name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama / spesialisasi..."
                class="form-control" style="width:220px;padding:7px 12px;">
              <button type="submit" class="btn btn-outline btn-sm">Cari</button>
            </form>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Dokter</a>
          </div>
        </div>
        <table>
          <thead><tr><th>No</th><th>Nama Dokter</th><th>Spesialisasi</th><th>Poli</th><th>Ruangan</th><th>Jam Praktik</th><th>Kuota</th><th>Rating</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($dokters as $i => $d): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td>
              <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:30px;height:30px;border-radius:50%;background:#e6f7f2;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#0d9488;">
                  <?= strtoupper(substr($d['nama'],3,2)) ?>
                </div>
                <span style="font-weight:500;"><?= htmlspecialchars($d['nama']) ?></span>
              </div>
            </td>
            <td><?= htmlspecialchars($d['spesialisasi']) ?></td>
            <td><span class="badge badge-teal"><?= htmlspecialchars($d['poli']) ?></span></td>
            <td><?= htmlspecialchars($d['ruangan']) ?></td>
            <td><?= substr($d['jam_mulai'],0,5) ?> – <?= substr($d['jam_selesai'],0,5) ?></td>
            <td><?= $d['kuota'] ?></td>
            <td>⭐ <?= $d['rating'] ?></td>
            <td>
              <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-teal btn-sm">Edit</a>
              <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus dokter <?= htmlspecialchars(addslashes($d['nama'])) ?>?')">
                <input type="hidden" name="hapus_id" value="<?= $d['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($dokters)): ?>
          <tr><td colspan="9" style="text-align:center;color:#9ca3af;padding:30px;">Tidak ada data dokter.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div></div>
    </div>
  </div>
</div>
</body>
</html>