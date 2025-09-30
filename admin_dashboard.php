<?php
require 'db.php';
session_start();
if(!isset($_SESSION['username'])){ header('Location: login.php'); exit; }

$filterTanggal = $_GET['tanggal'] ?? '';
$filterBulan   = $_GET['bulan']   ?? '';

$where = '1=1';
if ($filterTanggal){
  $safe = mysqli_real_escape_string($conn, $filterTanggal);
  $where .= " AND tanggal = '$safe'";
}
if ($filterBulan){
  $safe = mysqli_real_escape_string($conn, $filterBulan);
  $where .= " AND DATE_FORMAT(tanggal, '%Y-%m') = '$safe'";
}

$rows   = mysqli_query($conn, "SELECT * FROM antrian WHERE $where ORDER BY waktu_daftar DESC");
$bulan  = $filterBulan ?: date('Y-m');

// KPI (bulan)
$kpi = mysqli_query($conn, "
  SELECT 
    COUNT(*) total,
    SUM(status='Menunggu') menunggu,
    SUM(status='Dilayani') dilayani,
    SUM(status='Selesai') selesai
  FROM antrian 
  WHERE DATE_FORMAT(tanggal,'%Y-%m') = '$bulan'
");
$K = mysqli_fetch_assoc($kpi);

// Statistik per layanan (bulan)
$JL = ['COP','SSCC/SSCEC','SP3K','PHQC','PHQC 14 HARI','BUKU KESEHATAN'];
$stat = [];
foreach($JL as $j){
  $j_esc = mysqli_real_escape_string($conn,$j);
  $q = mysqli_query($conn,"SELECT COUNT(*) c FROM antrian WHERE DATE_FORMAT(tanggal,'%Y-%m')='$bulan' AND layanan='$j_esc'");
  $stat[$j] = (int)mysqli_fetch_assoc($q)['c'];
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard Admin – Sistem Antrian Pos Layanan Terpadu Trisakti</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"> <!-- Animate.css untuk animasi -->
  <link rel="stylesheet" href="style.css">
  <style>
    /* Tema khusus: Warna biru profesional untuk "Pos Layanan Terpadu Trisakti" */
    :root {
      --primary-color: #58a2daff; /* Biru utama */
      --secondary-color: #6c757d;
      --success-color: #198754;
      --warning-color: #ffc107;
      --trisakti-blue: #4377aaff; /* Biru gelap khas institusi */
      --trisakti-accent: #1f7490ff; /* Biru cerah untuk aksen */
    }
    body {
      background: linear-gradient(135deg, #c2e3f9ff 0%, #aae8feff 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .kpi {
      background: white;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: all 0.3s ease; /* Animasi hover */
      position: relative;
      overflow: hidden;
    }
    .kpi::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--trisakti-accent);
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }
    .kpi:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    }
    .kpi:hover::before {
      transform: scaleX(1);
    }
    .kpi-blue { border-left: 5px solid var(--primary-color); }
    .kpi-amber { border-left: 5px solid #fd7e14; }
    .kpi-purple { border-left: 5px solid #6f42c1; }
    .kpi-green { border-left: 5px solid var(--success-color); }
    .kpi-title { font-size: 0.9rem; color: var(--secondary-color); margin-bottom: 0.5rem; }
    .kpi-num { font-size: 2rem; font-weight: bold; color: var(--trisakti-blue); }
    .tile {
      background: white;
      border-radius: 10px;
      padding: 1rem;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      border-left: 4px solid var(--trisakti-accent);
    }
    .tile:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .section-title {
      color: var(--trisakti-blue);
      border-bottom: 2px solid var(--trisakti-accent);
      padding-bottom: 0.5rem;
    }
    .badge-status {
      animation: pulse 2s infinite; /* Animasi pulse untuk status */
    }
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    .animate-on-load {
      animation: fadeInUp 0.8s ease forwards;
      opacity: 0;
      transform: translateY(30px);
    }
    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    /* Animasi untuk tombol */
    .btn {
      transition: all 0.3s ease;
    }
    .btn:hover {
      transform: translateY(-2px);
    }
    /* Header khusus tema */
    .dashboard-header {
      background: linear-gradient(135deg, var(--trisakti-blue) 0%, var(--primary-color) 100%);
      color: white;
      padding: 2rem 0;
      margin-bottom: 2rem;
      border-radius: 0 0 20px 20px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .dashboard-header::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 100%;
      height: 200%;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
      animation: float 20s linear infinite;
    }
    @keyframes float {
      0% { transform: translateY(0px) rotate(0deg); }
      100% { transform: translateY(-100px) rotate(360deg); }
    }
    .card-round {
      border-radius: 15px;
    }
    .table-dark th {
      background-color: var(--trisakti-blue);
      color: black;
    }
  </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<!-- Header Tema Khusus -->
<div class="dashboard-header animate__animated animate__fadeInDown">
  <div class="container">
    <h1 class="fw-bold mb-2"><i class="bi bi-building-columns-fill me-3"></i>Sistem Antrian Pos Layanan Terpadu Trisakti</h1>
    <p class="mb-0"><i class="bi bi-clock-history me-2"></i>Dashboard Admin - Kelola Antrian Pelayanan Terintegrasi</p>
  </div>
</div>

<div class="container my-4">
  <h2 class="fw-bold text-center mb-4 animate-on-load">Dashboard Admin</h2>
  <p class="text-muted text-center animate-on-load" style="animation-delay: 0.2s;">Kelola data antrian pelayanan Trisakti dengan efisien</p>

  <!-- KPI dengan Ikon dan Animasi -->
  <div class="row g-3 mb-3">
    <div class="col-md-6 col-lg-3">
      <div class="kpi kpi-blue animate-on-load" style="animation-delay: 0.3s;">
        <i class="bi bi-people-fill fs-1 text-primary mb-2 d-block"></i> <!-- Ikon menarik: orang untuk total -->
        <div class="kpi-title">Total Antrian (<?=htmlspecialchars($bulan)?>)</div>
        <div class="kpi-num"><?= (int)($K['total']??0) ?></div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="kpi kpi-amber animate-on-load" style="animation-delay: 0.4s;">
        <i class="bi bi-hourglass-split fs-1 text-warning mb-2 d-block"></i> <!-- Ikon: jam pasir untuk menunggu -->
        <div class="kpi-title">Menunggu</div>
        <div class="kpi-num"><?= (int)($K['menunggu']??0) ?></div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="kpi kpi-purple animate-on-load" style="animation-delay: 0.5s;">
        <i class="bi bi-person-lines-fill fs-1 text-primary mb-2 d-block"></i> <!-- Ikon: orang dengan garis untuk dilayani -->
        <div class="kpi-title">Dilayani</div>
        <div class="kpi-num"><?= (int)($K['dilayani']??0) ?></div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="kpi kpi-green animate-on-load" style="animation-delay: 0.6s;">
        <i class="bi bi-check-circle-fill fs-1 text-success mb-2 d-block"></i> <!-- Ikon: centang untuk selesai -->
        <div class="kpi-title">Selesai</div>
        <div class="kpi-num"><?= (int)($K['selesai']??0) ?></div>
      </div>
    </div>
  </div>

  <!-- Filter & Export dengan Ikon -->
  <div class="card card-round shadow-sm mb-4 animate-on-load" style="animation-delay: 0.7s;">
    <div class="card-body">
      <h5 class="mb-3 section-title"><i class="bi bi-funnel-fill me-2 text-primary"></i>Filter & Export Data</h5>
      <form class="row gy-2 gx-3 align-items-end" method="GET">
        <div class="col-sm-4">
          <label class="form-label"><i class="bi bi-calendar-day me-1"></i>Filter Tanggal</label>
          <input type="date" name="tanggal" class="form-control" value="<?=htmlspecialchars($filterTanggal)?>">
        </div>
        <div class="col-sm-4">
          <label class="form-label"><i class="bi bi-calendar-month me-1"></i>Filter Bulan</label>
          <input type="month" name="bulan" class="form-control" value="<?=htmlspecialchars($bulan)?>">
        </div>
        <div class="col-sm-4 d-flex gap-2">
          <button class="btn btn-secondary" type="submit"><i class="bi bi-search me-1"></i>Terapkan</button>
          <a class="btn btn-outline-secondary" href="admin_dashboard.php"><i class="bi bi-arrow-clockwise me-1"></i>Reset</a>
          <a class="btn btn-success" href="export.php?tanggal=<?=urlencode($filterTanggal)?>&bulan=<?=urlencode($bulan)?>">
            <i class="bi bi-download me-1"></i>Export Spreadsheet
          </a>
          <a class="btn btn-outline-success" href="export_xlsx.php?tanggal=<?=urlencode($filterTanggal)?>&bulan=<?=urlencode($bulan)?>">
            <i class="bi bi-file-earmark-excel-fill me-1"></i>Export XLSX
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Statistik Layanan dengan Ikon dan Animasi -->
  <div class="card card-round shadow-sm mb-4 animate-on-load" style="animation-delay: 0.8s;">
    <div class="card-body">
      <h5 class="mb-3 section-title"><i class="bi bi-graph-up me-2 text-success"></i>Statistik per Jenis Layanan</h5>
      <div class="row g-3">
        <?php foreach($JL as $j): ?>
          <div class="col-sm-6 col-lg-4">
            <div class="tile animate-on-load" style="animation-delay: <?= (0.9 + array_search($j, $JL) * 0.1) ?>s;">
              <div class="d-flex justify-content-between align-items-center">
                <strong><i class="bi bi-clipboard2-check me-2 text-info"></i><?= htmlspecialchars($j) ?></strong> <!-- Ikon clipboard dengan centang -->
                <i class="bi bi-bar-chart-line text-muted fs-4"></i> <!-- Ikon chart untuk statistik -->
              </div>
              <div class="num mt-2 fs-4 fw-bold text-trisakti-blue"><?= $stat[$j] ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Tabel Data Antrian -->
  <div class="card card-round shadow-sm animate-on-load" style="animation-delay: 1s;">
    <div class="card-body">
      <h5 class="mb-3 section-title"><i class="bi bi-table me-2 text-warning"></i>Data Antrian</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th><i class="bi bi-hash"></i> #</th>
              <th><i class="bi bi-ticket-perforated"></i> Nomor Antrian</th>
              <th><i class="bi bi-building"></i> Perusahaan</th>
              <th><i class="bi bi-ship"></i> Kapal</th>
              <th><i class="bi bi-gear"></i> Layanan</th>
              <th><i class="bi bi-calendar"></i> Tanggal</th>
              <th><i class="bi bi-clock"></i> Waktu Daftar</th>
              <th><i class="bi bi-info-circle"></i> Status</th>
              <th><i class="bi bi-tools"></i> Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no=1;
            if (mysqli_num_rows($rows)):
              while($r = mysqli_fetch_assoc($rows)): ?>
                <tr id="row-<?=$r['id']?>" class="animate__animated animate__fadeIn" style="animation-delay: <?= $no * 0.1 ?>s;">
                  <td><?=$no++?></td>
                  <td><strong><?=htmlspecialchars($r['nomor_antrian'])?></strong></td>
                  <td><?=htmlspecialchars($r['perusahaan'])?></td>
                  <td><?=htmlspecialchars($r['kapal'])?></td>
                  <td><span class="badge text-bg-light"><i class="bi bi-list-ul me-1"></i><?=htmlspecialchars($r['layanan'])?></span></td>
                  <td><?=htmlspecialchars($r['tanggal'])?></td>
                  <td><?=htmlspecialchars($r['waktu_daftar'])?></td>
                  <td>
                    <?php
                      $cls = $r['status']=='Selesai'?'success':($r['status']=='Dilayani'?'primary':'warning');
                      $icon = $r['status']=='Selesai' ? 'check2-all' : ($r['status']=='Dilayani' ? 'play-fill' : 'clock');
                    ?>
                    <span class="badge text-bg-<?=$cls?> badge-status" id="status-<?=$r['id']?>">
                      <i class="bi bi-<?=$icon?> me-1"></i>
                      <?=htmlspecialchars($r['status'])?>
                    </span>
                  </td>
                  <td class="text-nowrap">
  <div class="btn-group btn-group-sm me-2">
    <button type="button" class="btn btn-outline-warning" onclick="ubahStatus(<?=$r['id']?>,'Menunggu')" title="Set ke Menunggu">
      <i class="bi bi-pause"></i>
    </button>
    <button type="button" class="btn btn-outline-primary" onclick="ubahStatus(<?=$r['id']?>,'Dilayani')" title="Set ke Dilayani">
      <i class="bi bi-play"></i>
    </button>
    <button type="button" class="btn btn-outline-success" onclick="ubahStatus(<?=$r['id']?>,'Selesai')" title="Set ke Selesai">
      <i class="bi bi-check-lg"></i>
    </button>
  </div>
  <div class="btn-group btn-group-sm">
    <a href="edit_data.php?id=<?= (int)$r['id'] ?>" class="btn btn-outline-warning" title="Edit Data">
      <i class="bi bi-pencil"></i>
    </a>
    <a href="hapus_data.php?id=<?= (int)$r['id'] ?>" class="btn btn-outline-danger"
       onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" title="Hapus Data">
      <i class="bi bi-trash"></i>
    </a>
  </div>
</td>
</tr>
    <?php endwhile;
            else: ?>
              <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data antrian</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div> <!-- Penutup container utama -->

<script>
async function ubahStatus(id, statusBaru){
  const fd = new FormData();
  fd.append('id', id);
  fd.append('status', statusBaru);
  const res = await fetch('update_status.php', { method:'POST', body:fd });
  const json = await res.json();
  if(json.ok){
    const badge = document.getElementById('status-'+id);
    const row = document.getElementById('row-'+id);
    badge.textContent = statusBaru;
    badge.className = 'badge badge-status text-bg-' + 
      (statusBaru==='Selesai'?'success':(statusBaru==='Dilayani'?'primary':'warning'));
    // Animasi transisi status
    row.classList.add('animate__animated', 'animate__pulse');
    setTimeout(() => row.classList.remove('animate__animated', 'animate__pulse'), 500);
  } else {
    alert('Gagal mengubah status');
  }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>