<?php
ob_start();  // Menyimpan output sementara dalam buffer
if (session_status() === PHP_SESSION_NONE) session_start();
$isLogin = isset($_SESSION['username']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="index.php">
      <i class="bi bi-life-preserver me-2"></i>Sistem Antrian Trisakti
      <small class="d-block d-lg-inline fw-normal ms-lg-2">BKK Banjarmasin</small>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="layanan.php">Informasi Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
        <?php if($isLogin): ?>
          <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php">Dashboard Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Dashboard Admin</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
