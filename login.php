<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Admin – Sistem Antrian Trisakti</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
/* ====== Latar tema pelabuhan ====== */
body{
  background-image:
    linear-gradient(rgba(11,82,116,.45), rgba(11,82,116,.45)),
    url('assets/latar-belakang.jpg');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  min-height: 100vh;
  margin: 0;
  color: #0f172a;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ====== Kartu Login (glassmorphism transparan biru rata) ====== */
.login-card{
  max-width: 620px; width:100%;
  border-radius: 20px;
  border: 1px solid rgba(25,67,164,.25);
  background: rgba(30, 98, 184, 0.35);  /* biru transparan rata */
  box-shadow: 0 10px 40px rgba(25,67,164,.28);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  overflow: hidden;
  position: relative;
}
/* Hilangkan gradient atas agar warna seragam */
.login-card::before{
  content:""; 
  position:absolute; 
  inset:0; 
  height:0; 
  background: transparent; 
}

/* ====== Header ====== */
.login-header{ position: relative; z-index:2; text-align:center; padding-top:24px; }
.login-title{ color:#0c1730; font-weight:800; letter-spacing:.3px; }

/* Logo besar + ring glow */
.brand-wrap{ position:relative; display:inline-block; margin-top: .35rem; }
.brand-ring{
  position:absolute; inset:-8px; border-radius:9999px;
  background: radial-gradient(closest-side, rgba(59,130,246,.25), transparent 70%);
  filter: blur(6px); animation: ringPulse 2s ease-in-out infinite;
}

@media (min-width: 992px){ .brand-logo{ width:112px; height:112px; } }

@keyframes ringPulse{
  0%,100%{ transform: scale(1); opacity:.9 }
  50%{ transform: scale(1.06); opacity:.6 }
}

/* ====== Input ====== */
.input-group-text{
  background: linear-gradient(135deg,#3874c7,#3874c7);
  color:#fff; border:none; border-radius:12px 0 0 12px;
}
.form-control{
  border-radius:0 12px 12px 0;
  border:1px solid rgba(25,67,164,.25);
  padding:.8rem .9rem;
  background: rgba(255, 255, 255, 0.6);  /* semi-transparan */
}
.form-control:focus{
  border-color:#1943a4;
  box-shadow:0 0 0 .22rem rgba(25,67,164,.18);
}

/* tombol login */
.btn-primary{
  background: linear-gradient(135deg,#122d39,#122d39);
  border:none; border-radius:14px;
  padding:.9rem 1rem; font-weight:700;
  box-shadow:0 6px 18px rgba(18,45,57,.25);
}
.btn-primary:hover{
  transform: translateY(-2px);
  background: linear-gradient(135deg,#1e6e86,#0a8fb1);
}

/* show/hide password button */
.btn-toggle-pass{
  border:1px solid rgba(25,67,164,.2); border-left:0;
  background:rgba(255,255,255,0.7);
  border-radius:0 12px 12px 0;
}

/* Badge fitur */
.feature-badges .badge{
  font-weight:600; padding:.6rem .8rem; border-radius: 999px;
  background: rgba(15,23,42,.06); border:1px solid rgba(15,23,42,.08);
}

/* dekor ikon tematik */
.decor-icon{ position:absolute; font-size:3rem; opacity:.1; z-index:0; }
.decor-ship{ top:18%; right:6%; color:#1b4f72; }
.decor-fish{ bottom:16%; left:6%; color:#f97316; }

.footer-note{ color:#f1f5f9; font-size:.9rem }

/* responsive */
@media (max-width: 768px){
  .decor-icon{ display:none; }
  .login-card{ margin: 1rem; }
}
  </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container py-5 d-flex justify-content-center align-items-center min-vh-100" data-aos="fade-up">
  <div class="login-card" data-aos="zoom-in" data-aos-delay="150">
    <!-- dekor -->
    <i class="bi bi-ship decor-icon decor-ship" aria-hidden="true"></i>
    <i class="bi bi-fish decor-icon decor-fish" aria-hidden="true"></i>

    <!-- header -->
    <div class="login-header px-4">
      <div class="brand-wrap" data-aos="fade-up" data-aos-delay="100">
        <span class="brand-ring"></span>
        <img src="assets/kmenkes.png" alt="Logo" class="brand-logo">
      </div>
      <h1 class="h3 login-title mt-3" data-aos="fade-up" data-aos-delay="180">Selamat Datang, Admin</h1>
      <p class="mb-0" style="color:#1b356a" data-aos="fade-up" data-aos-delay="220">
        Akses Sistem Antrian Pos Pelayanan Terpadu Trisakti
      </p>
    </div>

    <div class="card-body px-4 pb-4 pt-3 position-relative" style="z-index:2">
      <!-- Badges fitur -->
      <div class="feature-badges d-flex gap-2 justify-content-center flex-wrap mb-3" data-aos="fade-up" data-aos-delay="260">
        <span class="badge"><i class="bi bi-shield-lock me-1"></i>Akses Terproteksi</span>
        <span class="badge"><i class="bi bi-clock-history me-1"></i>Audit Log</span>
        <span class="badge"><i class="bi bi-activity me-1"></i>Uptime Tinggi</span>
      </div>

      <form action="proses_login.php" method="post" class="vstack gap-3" id="formLogin">
        <!-- username -->
        <div class="input-group" data-aos="zoom-in" data-aos-delay="320">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="username" class="form-control" placeholder="Masukkan username admin" autocomplete="username" required>
        </div>

        <!-- password + toggle -->
        <div class="input-group" data-aos="zoom-in" data-aos-delay="380">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" autocomplete="current-password" required>
          <button class="btn btn-toggle-pass" type="button" id="togglePass" aria-label="Tampilkan Password">
            <i class="bi bi-eye-slash"></i>
          </button>
        </div>

        <!-- submit -->
        <button class="btn btn-primary" id="btnLogin" data-aos="zoom-in" data-aos-delay="460">
          <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Panel Admin
        </button>
      </form>

      <div class="footer-note text-center mt-3" data-aos="fade-up" data-aos-delay="520">
        <i class="bi bi-shield-check me-1"></i>Login aman. Hubungi admin IT jika mengalami kendala.
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 900, once: true, offset: 100 });

  // Toggle show/hide password
  const pass = document.getElementById('password');
  const toggle = document.getElementById('togglePass');
  toggle.addEventListener('click', () => {
    const visible = pass.type === 'text';
    pass.type = visible ? 'password' : 'text';
    toggle.innerHTML = visible ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    toggle.setAttribute('aria-label', visible ? 'Tampilkan Password' : 'Sembunyikan Password');
  });

  // State tombol saat submit
  const form = document.getElementById('formLogin');
  const btn = document.getElementById('btnLogin');
  form.addEventListener('submit', () => {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
  });
</script>
</body>
</html>
