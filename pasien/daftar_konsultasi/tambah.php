<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
cekPasien();
$activePage = 'daftar_konsultasi';
$pid = $_SESSION['pasien_id'];

$pasien = $pdo->prepare("SELECT * FROM pasien WHERE id=?");
$pasien->execute([$pid]);
$p = $pasien->fetch();

$dokters = $pdo->query("SELECT * FROM dokter ORDER BY poli, nama")->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_final'])) {
    $dokter_id   = (int)$_POST['dokter_id'];
    $jenis       = $_POST['jenis'];
    $tgl         = $_POST['tgl_konsultasi'];
    $keluhan     = trim($_POST['keluhan']);
    $metode      = $_POST['metode_bayar'];
    $no_bpjs_inp = trim($_POST['no_bpjs'] ?? '');

    if (!$dokter_id) $errors[] = 'Dokter wajib dipilih.';
    if (!$tgl)       $errors[] = 'Tanggal konsultasi wajib diisi.';
    if (!$keluhan)   $errors[] = 'Keluhan wajib diisi.';

    if (empty($errors)) {
        // Generate kode
        $lastKode = $pdo->query("SELECT kode_konsul FROM konsultasi ORDER BY id DESC LIMIT 1")->fetchColumn();
        $num = $lastKode ? intval(substr($lastKode, 3)) + 1 : 1;
        $kode = 'OL-' . str_pad($num, 3, '0', STR_PAD_LEFT);

        // Nominal berdasarkan metode
        $nominals = ['BPJS'=>0,'Transfer BCA'=>55000,'Transfer Mandiri'=>55000,'E-Wallet'=>55000,'Umum'=>55000];
        $nominal  = $nominals[$metode] ?? 55000;

        $stmt = $pdo->prepare("INSERT INTO konsultasi
            (kode_konsul,pasien_id,dokter_id,jenis,tgl_konsultasi,keluhan,metode_bayar,no_bpjs,nominal)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$kode,$pid,$dokter_id,$jenis,$tgl,$keluhan,$metode,$no_bpjs_inp,$nominal]);
        header('Location: index.php?msg=daftar'); exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><title>Daftar Konsultasi Baru - SmartClinic</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">
  <?php include '../../includes/sidebar_pasien.php'; ?>
  <div class="main-content">
    <div class="page-header">
      <h1>Daftar Konsultasi</h1>
    </div>
    <div class="page-content">
      <h2 style="font-size:20px;font-weight:700;margin-bottom:4px;">Daftar Konsultasi Baru</h2>
      <p style="color:#6b7280;font-size:13px;margin-bottom:20px;">Lengkapi formulir pendaftaran sesuai data diri Anda</p>

      <?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>',$errors) ?></div><?php endif; ?>

      <!-- Steps indicator (JS-controlled) -->
      <div class="steps" id="stepsBar">
        <div class="step-item done" id="step-ind-1"><div class="step-circle">✓</div><div class="step-label">Data Diri</div></div>
        <div class="step-item" id="step-ind-2"><div class="step-circle">2</div><div class="step-label">Pilih Layanan</div></div>
        <div class="step-item" id="step-ind-3"><div class="step-circle">3</div><div class="step-label">Pilih Dokter</div></div>
        <div class="step-item" id="step-ind-4"><div class="step-circle">4</div><div class="step-label">Keluhan & Bayar</div></div>
      </div>

      <form method="POST" id="formKonsul">
        <input type="hidden" name="submit_final" value="1">
        <input type="hidden" name="jenis"         id="hJenis"   value="Online">
        <input type="hidden" name="dokter_id"     id="hDokter"  value="">
        <input type="hidden" name="tgl_konsultasi" id="hTgl"    value="">
        <input type="hidden" name="metode_bayar"  id="hMetode"  value="">

        <!-- STEP 1: Data Diri (read-only) -->
        <div class="card" id="step1">
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
              <div style="width:28px;height:28px;border-radius:50%;background:#0f3d35;color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;">1</div>
              <div><div style="font-weight:600;font-size:15px;">Data Diri Pasien</div><div style="font-size:12px;color:#6b7280;">Isi sesuai KTP / Kartu Identitas</div></div>
            </div>
            <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;padding:12px;font-size:12px;color:#92400e;margin-bottom:18px;">
              ⚠ Data berikut terisi otomatis dari profil Anda. Pastikan data sudah benar sebelum melanjutkan.
            </div>
            <div class="form-grid-2">
              <div class="form-group"><label class="form-label">Nama Lengkap (sesuai KTP)</label>
                <input class="form-control" value="<?= htmlspecialchars($p['nama']) ?>" disabled></div>
              <div class="form-group"><label class="form-label">NIK</label>
                <input class="form-control" value="<?= $p['nik'] ?>" disabled></div>
            </div>
            <div class="form-grid-3">
              <div class="form-group"><label class="form-label">Tanggal Lahir</label>
                <input class="form-control" value="<?= date('d/m/Y',strtotime($p['tgl_lahir'])) ?>" disabled></div>
              <div class="form-group"><label class="form-label">Jenis Kelamin</label>
                <input class="form-control" value="<?= $p['jenis_kelamin'] ?>" disabled></div>
              <div class="form-group"><label class="form-label">Golongan Darah</label>
                <input class="form-control" value="<?= $p['gol_darah'] ?: '-' ?>" disabled></div>
            </div>
            <div class="form-group"><label class="form-label">Alamat</label>
              <input class="form-control" value="<?= htmlspecialchars($p['alamat']) ?>" disabled></div>
            <div style="display:flex;justify-content:flex-end;margin-top:8px;">
              <button type="button" onclick="goStep(2)" class="btn btn-primary">Lanjut →</button>
            </div>
          </div>
        </div>

        <!-- STEP 2: Pilih Layanan -->
        <div class="card" id="step2" style="display:none;">
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
              <div style="width:28px;height:28px;border-radius:50%;background:#0f3d35;color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;">2</div>
              <div><div style="font-weight:600;font-size:15px;">Pilih Jenis Layanan & Jadwal</div></div>
            </div>
            <div style="margin-bottom:16px;font-weight:600;font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">Jenis Konsultasi</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px;">
              <div id="cardOffline" onclick="pilihJenis('Offline')"
                style="border:2px solid #e5e7eb;border-radius:12px;padding:20px;text-align:center;cursor:pointer;transition:.2s;">
                <div style="font-size:28px;margin-bottom:8px;">🏢</div>
                <div style="font-weight:600;font-size:15px;">Offline</div>
                <div style="color:#0d9488;font-size:12px;margin:4px 0;">Datang langsung ke klinik</div>
                <div style="color:#6b7280;font-size:12px;">Cocok untuk pemeriksaan fisik & konsultasi mendalam.</div>
              </div>
              <div id="cardOnline" onclick="pilihJenis('Online')"
                style="border:2px solid #0d9488;border-radius:12px;padding:20px;text-align:center;cursor:pointer;background:#f0fdfa;transition:.2s;">
                <div style="font-size:28px;margin-bottom:8px;">💬</div>
                <div style="font-weight:600;font-size:15px;">Online</div>
                <div style="color:#0d9488;font-size:12px;margin:4px 0;">Chat / konsultasi jarak jauh</div>
                <div style="color:#6b7280;font-size:12px;">Cocok untuk konsultasi ringan dari rumah.</div>
                <div style="margin-top:10px;"><span style="background:#0d9488;color:#fff;padding:4px 12px;border-radius:20px;font-size:12px;">✓ Dipilih</span></div>
              </div>
            </div>

            <div style="font-weight:600;font-size:13px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;margin-bottom:14px;">Spesialisasi & Jadwal</div>
            <div class="form-grid-3">
              <div class="form-group"><label class="form-label">Poli / Spesialisasi *</label>
                <select id="selPoli" class="form-control" onchange="filterDokter()">
                  <option value="">-- Pilih Poli --</option>
                  <?php
                  $polis = array_unique(array_column($dokters,'poli'));
                  foreach ($polis as $pl):
                  ?><option value="<?= $pl ?>"><?= $pl ?></option><?php endforeach; ?>
                </select></div>
              <div class="form-group"><label class="form-label">Tanggal Kunjungan *</label>
                <input type="date" id="inpTgl" class="form-control" min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"></div>
              <div class="form-group"><label class="form-label">Metode Pembayaran *</label>
                <select id="selMetode" class="form-control" onchange="toggleBpjs()">
                  <option value="Transfer BCA">Transfer BCA</option>
                  <option value="Transfer Mandiri">Transfer Mandiri</option>
                  <option value="E-Wallet">E-Wallet</option>
                  <option value="BPJS">BPJS Kesehatan</option>
                  <option value="Umum">Umum</option>
                </select></div>
            </div>
            <div id="bpjsField" style="display:none;" class="form-group">
              <label class="form-label">No. Kartu BPJS</label>
              <input id="inpBpjs" class="form-control" placeholder="Wajib diisi jika memilih BPJS">
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:8px;">
              <button type="button" onclick="goStep(1)" class="btn btn-outline">← Kembali</button>
              <button type="button" onclick="toStep3()" class="btn btn-primary">Lanjut →</button>
            </div>
          </div>
        </div>

        <!-- STEP 3: Pilih Dokter -->
        <div class="card" id="step3" style="display:none;">
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
              <div style="width:28px;height:28px;border-radius:50%;background:#0f3d35;color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;">3</div>
              <div><div style="font-weight:600;font-size:15px;">Pilih Dokter & Jam Praktik</div></div>
            </div>
            <div id="dokterList" style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
              <!-- Diisi oleh JS -->
            </div>
            <div id="noDokter" style="display:none;text-align:center;padding:30px;color:#9ca3af;">Pilih poli terlebih dahulu.</div>
            <div style="display:flex;justify-content:space-between;margin-top:18px;">
              <button type="button" onclick="goStep(2)" class="btn btn-outline">← Kembali</button>
              <button type="button" onclick="toStep4()" class="btn btn-primary" id="btnStep3Next">Lanjut →</button>
            </div>
          </div>
        </div>

        <!-- STEP 4: Keluhan & Konfirmasi -->
        <div class="card" id="step4" style="display:none;">
          <div class="card-body">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
              <div style="width:28px;height:28px;border-radius:50%;background:#0f3d35;color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;">4</div>
              <div><div style="font-weight:600;font-size:15px;">Keluhan & Konfirmasi Pendaftaran</div></div>
            </div>

            <!-- Ringkasan -->
            <div style="background:#f9fafb;border-radius:10px;padding:16px;margin-bottom:18px;">
              <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;margin-bottom:12px;">Ringkasan Pendaftaran</div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:13px;">
                <div><span style="color:#6b7280;">Nama Pasien</span><br><strong><?= htmlspecialchars($p['nama']) ?></strong></div>
                <div><span style="color:#6b7280;">NIK</span><br><strong><?= $p['nik'] ?></strong></div>
                <div><span style="color:#6b7280;">Jenis</span><br><strong id="sumJenis" style="color:#0d9488;">Online (Chat Dokter)</strong></div>
                <div><span style="color:#6b7280;">Pembayaran</span><br><strong id="sumMetode">–</strong></div>
                <div><span style="color:#6b7280;">Dokter</span><br><strong id="sumDokter">–</strong></div>
                <div><span style="color:#6b7280;">Tanggal</span><br><strong id="sumTgl">–</strong></div>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Keluhan Utama *</label>
              <textarea name="keluhan" id="keluhan" class="form-control" rows="4"
                placeholder="Tuliskan keluhan Anda secara detail..."
                required><?= htmlspecialchars($_POST['keluhan']??'') ?></textarea>
            </div>

            <!-- Rincian Bayar -->
            <div style="background:#f0f9ff;border-radius:10px;padding:16px;margin-bottom:18px;">
              <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#0369a1;margin-bottom:10px;">Rincian Pembayaran</div>
              <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;">
                <span>Biaya Konsultasi Online</span><span id="biayaKonsul">Rp 50.000</span>
              </div>
              <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px;">
                <span>Biaya Administrasi</span><span id="biayaAdmin">Rp 5.000</span>
              </div>
              <div style="display:flex;justify-content:space-between;font-size:14px;font-weight:700;border-top:1px solid #bae6fd;padding-top:10px;">
                <span>Total Bayar</span><span id="totalBayar">Rp 55.000</span>
              </div>
            </div>

            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px;font-size:12px;color:#166534;margin-bottom:16px;">
              ✅ Dengan mengklik <strong>"Konfirmasi Pendaftaran"</strong>, Anda setuju melakukan pembayaran tepat waktu agar sesi konsultasi dapat dimulai.
            </div>

            <div style="display:flex;justify-content:space-between;">
              <button type="button" onclick="goStep(3)" class="btn btn-outline">← Kembali</button>
              <button type="submit" class="btn btn-primary">Konfirmasi & Bayar →</button>
            </div>
          </div>
        </div>
      </form><!-- end form -->
    </div>
  </div>
</div>

<script>
const allDokters = <?= json_encode($dokters) ?>;
let selectedDokter = null;
let currentStep = 1;

function goStep(n) {
  document.querySelectorAll('#step1,#step2,#step3,#step4').forEach(el => el.style.display = 'none');
  document.getElementById('step' + n).style.display = 'block';
  currentStep = n;
  updateStepBar(n);
}

function updateStepBar(n) {
  for (let i = 1; i <= 4; i++) {
    const ind = document.getElementById('step-ind-' + i);
    const circ = ind.querySelector('.step-circle');
    ind.classList.remove('done','active');
    if (i < n) { ind.classList.add('done'); circ.textContent = '✓'; }
    else if (i === n) { ind.classList.add('active'); circ.textContent = i; }
    else { circ.textContent = i; }
  }
}

function pilihJenis(j) {
  document.getElementById('hJenis').value = j;
  const on  = document.getElementById('cardOnline');
  const off = document.getElementById('cardOffline');
  if (j === 'Online') {
    on.style.border  = '2px solid #0d9488'; on.style.background  = '#f0fdfa';
    off.style.border = '2px solid #e5e7eb'; off.style.background = '#fff';
    on.innerHTML  = on.innerHTML.replace(/✓ Dipilih|Pilih/g,'').replace('</div>\n            </div>','<div style="margin-top:10px;"><span style="background:#0d9488;color:#fff;padding:4px 12px;border-radius:20px;font-size:12px;">✓ Dipilih</span></div></div>');
    updateBiaya(false);
  } else {
    off.style.border = '2px solid #0d9488'; off.style.background = '#f0fdfa';
    on.style.border  = '2px solid #e5e7eb'; on.style.background  = '#fff';
    updateBiaya(true);
  }
}

function updateBiaya(isOffline) {
  const metode = document.getElementById('selMetode').value;
  if (metode === 'BPJS') {
    document.getElementById('biayaKonsul').textContent = 'Rp 0';
    document.getElementById('biayaAdmin').textContent  = 'Rp 0';
    document.getElementById('totalBayar').textContent  = 'Rp 0 (BPJS)';
  } else {
    document.getElementById('biayaKonsul').textContent = 'Rp 50.000';
    document.getElementById('biayaAdmin').textContent  = 'Rp 5.000';
    document.getElementById('totalBayar').textContent  = 'Rp 55.000';
  }
}

function toggleBpjs() {
  const m = document.getElementById('selMetode').value;
  document.getElementById('bpjsField').style.display = m === 'BPJS' ? 'block' : 'none';
  updateBiaya(false);
}

function filterDokter() {
  const poli = document.getElementById('selPoli').value;
  const list = document.getElementById('dokterList');
  const none = document.getElementById('noDokter');
  const filtered = poli ? allDokters.filter(d => d.poli === poli) : allDokters;
  if (!filtered.length) { list.innerHTML = ''; none.style.display = 'block'; return; }
  none.style.display = 'none';
  list.innerHTML = filtered.map(d => `
    <div id="dc-${d.id}" onclick="pilihDokter(${d.id},'${d.nama.replace(/'/g,"\\'")}','${d.poli}')"
      style="border:2px solid #e5e7eb;border-radius:12px;padding:16px;cursor:pointer;transition:.2s;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
        <div style="width:36px;height:36px;border-radius:50%;background:#e6f7f2;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#0d9488;">${d.nama.split(' ').slice(1,3).map(n=>n[0]).join('')}</div>
        <div><div style="font-weight:600;font-size:13px;">${d.nama}</div><div style="color:#0d9488;font-size:11px;">${d.spesialisasi}</div></div>
      </div>
      <div style="font-size:12px;color:#374151;">⭐ ${d.rating} &nbsp;·&nbsp; ${d.ulasan||''}</div>
      <div style="font-size:12px;color:#374151;margin-top:4px;">🕐 ${d.jam_mulai.substr(0,5)} – ${d.jam_selesai.substr(0,5)} WIB</div>
      <div style="font-size:12px;color:#374151;">👥 Kuota: ${d.kuota} tersisa</div>
      <div style="margin-top:10px;" id="btn-dok-${d.id}">
        <div style="text-align:center;padding:7px;border:1px solid #d1d5db;border-radius:8px;font-size:13px;">Pilih</div>
      </div>
    </div>`).join('');
}

function pilihDokter(id, nama, poli) {
  selectedDokter = {id, nama, poli};
  document.getElementById('hDokter').value = id;
  document.querySelectorAll('[id^="dc-"]').forEach(el => {
    el.style.border = '2px solid #e5e7eb'; el.style.background = '#fff';
  });
  const card = document.getElementById('dc-' + id);
  card.style.border = '2px solid #0d9488'; card.style.background = '#f0fdfa';
  document.getElementById('btn-dok-'+id).innerHTML =
    '<div style="text-align:center;padding:7px;background:#0d9488;color:#fff;border-radius:8px;font-size:13px;">✓ Dipilih</div>';
}

function toStep3() {
  if (!document.getElementById('selPoli').value) { alert('Pilih poli/spesialisasi terlebih dahulu.'); return; }
  if (!document.getElementById('inpTgl').value)  { alert('Pilih tanggal kunjungan.'); return; }
  document.getElementById('hMetode').value = document.getElementById('selMetode').value;
  document.getElementById('hTgl').value    = document.getElementById('inpTgl').value;
  filterDokter();
  goStep(3);
}

function toStep4() {
  if (!selectedDokter) { alert('Pilih dokter terlebih dahulu.'); return; }
  // Update summary
  const jenis = document.getElementById('hJenis').value;
  const tgl   = document.getElementById('hTgl').value;
  const metode= document.getElementById('hMetode').value;
  document.getElementById('sumJenis').textContent  = jenis + ' (' + (jenis==='Online'?'Chat Dokter':'Kunjungan Klinik') + ')';
  document.getElementById('sumDokter').textContent = selectedDokter.nama;
  document.getElementById('sumMetode').textContent = metode;
  document.getElementById('sumTgl').textContent    = new Date(tgl).toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'});
  updateBiaya(jenis==='Offline');
  goStep(4);
}

// Init
pilihJenis('Online');
updateStepBar(1);
</script>
</body>
</html>