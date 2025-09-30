<?php require 'db.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Beranda – Sistem Antrian Trisakti</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"> <!-- AOS untuk animasi -->
  <style>
    /* Tema maritim subtle: biru laut, teal, emas highlight */
    html, body { height: 100%; margin: 0; background: transparent !important; }
    /* Pola gelombang maritim di body - subtle */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: repeating-linear-gradient(
        135deg,
        transparent,
        transparent 15px,
        rgba(30, 64, 175, 0.03) 15px, /* Ombak biru laut tipis */
        rgba(30, 64, 175, 0.03) 17px
      );
      z-index: -1;
      opacity: 0.6; /* Subtle tapi terlihat */
    }

    
header {
  background: transparent !important;
  color: #ffffff;
  text-shadow: 0 1px 2px rgba(0,0,0,0.25);
}

    .card {
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(15, 118, 110, 0.15); /* Shadow teal lembut */
      transition: box-shadow 0.3s ease, transform 0.3s ease;
      border: 1px solid rgba(15, 118, 110, 0.2); /* Border teal tipis */
    }
    .card:hover {
      box-shadow: 0 8px 24px rgba(15, 118, 110, 0.2);
      transform: translateY(-2px);
    }
    h1 {
      animation: fadeInDown 1s ease-out;
      position: relative;
    }
    h1::before {
      content: '⚓ '; /* Ikon anchor di title */
      font-size: 1.2em;
      color: #fbbf24; /* Emas subtle */
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .text-success {
      color: #0f766e !important; /* Teal untuk success (maritim) */
    }
    .text-warning {
      color: #fbbf24 !important; /* Emas untuk warning */
    }
    .text-purple {
      color: #1e40af !important; /* Biru laut untuk purple/dokumen */
    }
    .btn-primary {
      background: linear-gradient(to right, #1e40af, #0f766e); /* Gradasi biru-teal */
      border-color: #fbbf24; /* Border emas */
      color: white;
      transition: all 0.2s ease;
    }
    .btn-primary:hover {
      background: #1e3a8a; /* Biru lebih gelap */
      transform: scale(1.05);
      box-shadow: 0 4px 8px rgba(30, 64, 175, 0.3);
    }
    .bi, [class*="emoji"] {
      transition: transform 0.2s ease, color 0.2s ease;
    }
    .card:hover .bi, .card:hover [class*="emoji"] {
      transform: scale(1.1);
      color: #fbbf24; /* Hover ke emas */
    }
    .footer-dark {
      background: linear-gradient(135deg, #0f766e 0%, #1e40af 100%); /* Gradasi teal ke biru */
      color: #e0f2fe; /* Teks biru muda */
      border-top: 1px solid rgba(251, 191, 36, 0.2); /* Garis emas tipis */
    }
    .footer-dark a {
      color: #fbbf24; /* Link emas */
      text-decoration: none;
    }
    .footer-dark a:hover {
      color: #ffffff;
    }
    .alert-light {
      border: 1px solid rgba(15, 118, 110, 0.2); /* Border teal */
      background: rgba(240, 249, 255, 0.8); /* Biru muda transparan */
    }
    .form-label::before {
      margin-right: 5px; /* Ruang untuk ikon di label */
    }

    /* Print optimization - latar putih polos */
    @media print {
      body::before { display: none !important; }
      body { background: #fff !important; }
      
header {
  background: transparent !important;
  color: #ffffff;
  text-shadow: 0 1px 2px rgba(0,0,0,0.25);
}

      .card { box-shadow: none !important; border: 1px solid #000 !important; }
      .btn, .bi { display: none !important; } /* Sembunyikan tombol & ikon saat print */
      .footer-dark { background: #fff !important; color: #000 !important; }
      h1::before { content: '' !important; }
    }
  </style>

  <style>

  
  /* === Glassmorphism Blue for Cards (Ilham patch v2) === */
  .card {
    background: linear-gradient(135deg, rgba(59,130,246,0.12), rgba(56,189,248,0.08)) !important; /* lembut, tidak pekat */
    -webkit-backdrop-filter: blur(10px) saturate(130%) !important;
    backdrop-filter: blur(10px) saturate(130%) !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.18) !important;
    border-radius: 16px !important;
  }
  .card-header, .card-footer {
    background: transparent !important;
    border: none !important;
  }
  .card .list-group-item {
    background: rgba(255,255,255,0.35) !important;
    border-color: rgba(255, 255, 255, 0.28) !important;
    -webkit-backdrop-filter: blur(6px);
    backdrop-filter: blur(6px);
  }
  /* Jangan override semua warna teks di dalam card */
  .card h1, .card h2, .card h3, .card h4, .card h5, .card h6, .card .card-title {
    color: #0f172a !important; /* slate-900 agar kontras */
  }
  .card p, .card label, .card small, .card .text-muted {
    color: #1e293b !important;
  }
  /* Form control biru kaca transparan */
  
.card .form-control, .card .form-select, .card .input-group-text {
  background: linear-gradient(135deg, rgba(30, 64, 175, 0.55), rgba(37, 99, 235, 0.45)) !important; /* biru kaca lebih gelap */
  -webkit-backdrop-filter: blur(10px) saturate(140%) !important;
  backdrop-filter: blur(10px) saturate(140%) !important;
  border: 1px solid rgba(255, 255, 255, 0.38) !important;
  color: #ECF2FF !important; /* teks sangat terang */
  caret-color: #ffffff !important;
}

  .card .form-control::placeholder { color: rgba(234, 242, 255, 0.75) !important; }
  /* Tombol tetap tegas */
  .card .btn {
    background: linear-gradient(135deg, rgba(59,130,246,0.85), rgba(56,189,248,0.85)) !important;
    border: 0 !important;
    color: #ffffff !important;
  }
  .card .btn:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(15, 23, 42, 0.25); }
  /* Badge halus */
  .badge {
    background: rgba(59, 130, 246, 0.35) !important;
    border: 1px solid rgba(255, 255, 255, 0.25);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
  }
  a { color: #ffffffff !important; }
  a:hover { color: #0b63ff !important; }
  /* === End Glassmorphism patch === */
    

  </style>
<style>

  /* === Latar belakang foto + overlay (Ilham patch) === */
  html, body { min-height: 100%; }
  body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: url('assets/latar-belakang.jpg') center center / cover no-repeat;
    z-index: -2;
    transform: translateZ(0);
  }
  /* Overlay gradasi agar teks tetap terbaca di atas foto */
  
  body::after { content: none !important; }
    
  /* Pastikan container utama transparan agar latar terlihat */
  .container, .container-fluid, .row, main {
    background: transparent !important;
  }
  /* === End patch === */

</style>

  <style>
  /* Override penutup untuk konflik card border/shadow dari CSS lama */
  .card { box-shadow: 0 8px 24px rgba(15,23,42,.18) !important; border: 1px solid rgba(255,255,255,.25) !important; }
  </style>

<style>

/* === Hero/Title Banner Glass === */
header .container {
  background: linear-gradient(135deg, rgba(59,130,246,0.14), rgba(125,211,252,0.10)) !important;
  -webkit-backdrop-filter: blur(12px) saturate(140%) !important;
  backdrop-filter: blur(12px) saturate(140%) !important;
  border: 1px solid rgba(255,255,255,0.28) !important;
  border-radius: 20px;
  padding: 1.75rem !important;
  box-shadow: 0 12px 30px rgba(15,23,42,.20);
}
header h1, header p { color: #ffffff !important; }

</style>

<style>
  /* Enforced: input biru kaca transparan di dalam card */
  
.card .form-control, .card .form-select, .card .input-group-text {
  background: linear-gradient(135deg, rgba(30, 64, 175, 0.55), rgba(37, 99, 235, 0.45)) !important; /* biru kaca lebih gelap */
  -webkit-backdrop-filter: blur(10px) saturate(140%) !important;
  backdrop-filter: blur(10px) saturate(140%) !important;
  border: 1px solid rgba(255, 255, 255, 0.38) !important;
  color: #ECF2FF !important; /* teks sangat terang */
  caret-color: #ffffff !important;
}

  .card .form-control::placeholder { color: rgba(234, 242, 255, 0.75) !important; }
</style>

<style>
/* === Footer: glass gelap kontras tinggi === */
footer.footer-dark {
  background: linear-gradient(135deg, rgba(2,6,23,0.80), rgba(30,58,138,0.78)) !important; /* nyaris solid untuk keterbacaan */
  -webkit-backdrop-filter: blur(10px) saturate(120%);
  backdrop-filter: blur(10px) saturate(120%);
  color: #f8fafc !important; /* slate-50 */
  border-top: 1px solid rgba(255,255,255,0.25);
  box-shadow: 0 -8px 24px rgba(2,6,23,.35);
}
footer.footer-dark a { color: #dbeafe !important; text-decoration: underline; }
footer.footer-dark a:hover { color: #ffffff !important; }
footer.footer-dark .container { font-size: 1rem; line-height: 1.65; } /* huruf lebih besar */
footer.footer-dark strong { color: #ffffff; }
footer hr { border-color: rgba(255,255,255,0.25) !important; opacity: 1 !important; }

/* === Glass lebih kontras untuk keterbacaan (lanjut usia) === */
/* Card dasar sedikit lebih padat */
.card {
  background: linear-gradient(135deg, rgba(59,130,246,0.22), rgba(56,189,248,0.18)) !important;
  border: 1px solid rgba(255,255,255,0.35) !important;
  box-shadow: 0 10px 28px rgba(15,23,42,.22) !important;
}
/* Input/select lebih jelas */

.card .form-control, .card .form-select, .card .input-group-text {
  background: linear-gradient(135deg, rgba(30, 64, 175, 0.55), rgba(37, 99, 235, 0.45)) !important; /* biru kaca lebih gelap */
  -webkit-backdrop-filter: blur(10px) saturate(140%) !important;
  backdrop-filter: blur(10px) saturate(140%) !important;
  border: 1px solid rgba(255, 255, 255, 0.38) !important;
  color: #ECF2FF !important; /* teks sangat terang */
  caret-color: #ffffff !important;
}

.card .form-control::placeholder { color: rgba(234, 242, 255, 0.75) !important; }
/* Label dan teks di dalam card dipertegas */
.card label, .card .text-muted { color: #0f172a !important; opacity: .9; }
/* Tombol: warna solid agar jelas */
.card .btn {
  background: #2563eb !important; /* biru solid */
  color: #fff !important;
  border: 0 !important;
}
.card .btn:focus-visible, .form-control:focus-visible, .form-select:focus-visible {
  outline: 3px solid #93c5fd !important; outline-offset: 2px;
}
</style>


<style>
/* Dark input extras */
.card .input-group-text {
  color: #E6EEFF !important;
}
.card .form-control:focus, .card .form-select:focus {
  box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.35) !important; /* ring fokus terang */
  border-color: rgba(255,255,255,0.55) !important;
}
/* Date picker icon (webkit) */
.card input[type="date"]::-webkit-calendar-picker-indicator {
  filter: invert(1) opacity(0.85);
}
</style>


<style>
/* === Glass lebih terlihat (kurangi transparansi) === */
.card {
  background: linear-gradient(135deg, rgba(59,130,246,0.35), rgba(56,189,248,0.28)) !important;
  -webkit-backdrop-filter: blur(14px) saturate(140%) !important;
  backdrop-filter: blur(14px) saturate(140%) !important;
  border: 1px solid rgba(255,255,255,0.45) !important;
  box-shadow: 0 12px 32px rgba(15,23,42,.25) !important;
}
.card .list-group-item {
  background: rgba(255,255,255,0.80) !important;
  border-color: rgba(15,23,42,0.12) !important;
}
/* Banner container lebih tegas */
header .container {
  background: linear-gradient(135deg, rgba(59,130,246,0.28), rgba(125,211,252,0.22)) !important;
  -webkit-backdrop-filter: blur(14px) saturate(140%) !important;
  backdrop-filter: blur(14px) saturate(140%) !important;
  border: 1px solid rgba(255,255,255,0.38) !important;
  box-shadow: 0 12px 30px rgba(15,23,42,.24) !important;
}
/* Footer teks tetap putih terang untuk kontras */
footer.footer-dark, footer.footer-dark * { color: #F8FAFC !important; }
</style>

</head>
        
<body>
<?php include 'navbar.php'; ?>

<header class="py-5" data-aos="fade-up" data-aos-duration="800">
  <div class="container text-white">
    <div class="row align-items-center g-3 g-lg-0"> <!-- Gap untuk spacing di mobile -->
      <!-- Logo Kiri (Kemenkes) - Tanpa latar belakang -->
       <div class="col-lg-2 col-12 text-center text-lg-start" data-aos="fade-right" data-aos-delay="100"> <!-- Fade dari kiri -->
        <img src="assets/kmenkes.png" alt="Logo Kemenkes" class="img-fluid rounded-3 shadow-sm" style="max-height:180px; width: auto; display: block; margin: 0 auto;">
      </div>
      <!-- Teks Judul & Deskripsi (Tengah) -->
       <div class="col-lg-8 col-12" data-aos="fade-down" data-aos-delay="300">
        <h1 class="fw-bold display-4 text-center">Sistem Antrian Pos Pelayanan Terpadu Trisakti</h1>
        <p class="lead mb-0 fs-5 text-center">Balai Kekarantinaan Kesehatan Banjarmasin</p>
      </div>
      <!-- Logo Kanan (BKK) - Tanpa latar belakang -->
       <div class="col-lg-2 col-12 text-center text-lg-end" data-aos="fade-left" data-aos-delay="300"> <!-- Fade dari kanan -->
        <img src="assets/Logo-BKK-2benar.png" alt="Logo BKK Banjarmasin" class="img-fluid rounded-3 shadow-sm" style="max-height:180px; width: auto; display: block; margin: 0 auto;">
      </div>
    </div>
  </div>
</header>

<main class="container my-4" data-aos="fade-up" data-aos-duration="800">
  <div class="row g-4">
    <!-- Form Pendaftaran dengan ikon tambahan -->
    <div class="col-lg-7">
      <div class="card" data-aos="fade-up" data-aos-delay="100">
        <div class="card-body">
          <h5 class="mb-3"><i class="bi bi-journal-text me-2" style="color: #1e40af;"></i>Pendaftaran Antrian 🚢</h5>
          <form action="proses_daftar.php" method="POST" class="row g-3">
            <div class="col-md-12">
              <label class="form-label"><i class="bi bi-building me-1" style="color: #0f766e;"></i>Nama Perusahaan *</label>
              <input type="text" name="perusahaan" class="form-control" required>
            </div>
            <div class="col-md-12">
              <label class="form-label"><i class="bi bi-ship me-1" style="color: #0f766e;"></i>Nama Kapal *</label>
              <input type="text" name="kapal" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label"><i class="bi bi-file-earmark-medical me-1" style="color: #0f766e;"></i>Jenis Layanan *</label>
              <select name="layanan" class="form-select" required>
                <option value="">Pilih jenis layanan</option>
                <option value="COP">COP</option>
                <option value="SSCC/SSCEC">SSCC/SSCEC</option>
                <option value="SP3K">SP3K</option>
                <option value="PHQC">PHQC</option>
                <option value="PHQC 14 HARI">PHQC 14 HARI</option>
                <option value="BUKU KESEHATAN">BUKU KESEHATAN</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label"><i class="bi bi-calendar-event me-1" style="color: #0f766e;"></i>Tanggal Pelayanan *</label>
              <input type="date" name="tanggal" id="tgl" class="form-control" required>
            </div>
            <div class="col-12">
              <button class="btn btn-primary px-4" data-aos="zoom-in" data-aos-delay="200">
                <i class="bi bi-check2-circle me-1"></i> Daftar Antrian ⚓
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Info Antrian Hari Ini dengan ikon tambahan -->
    <div class="col-lg-5">
      <div class="card mb-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card-body">
          <h5 class="mb-3"><i class="bi bi-people-fill me-2" style="color: #1e40af;"></i>Informasi Antrian 📋</h5>
          <?php
            $today = date('Y-m-d');
            $q = "SELECT 
                    COUNT(*) total,
                    SUM(status='Menunggu') menunggu,
                    SUM(status='Dilayani') dilayani
                  FROM antrian WHERE tanggal='$today'";
            $s = mysqli_query($conn,$q);
            $st = mysqli_fetch_assoc($s);
          ?>
          <div class="vstack gap-3">
            <div class="alert alert-light d-flex align-items-center mb-0" data-aos="zoom-in" data-aos-delay="300">
              <i class="bi bi-people fs-4 text-success me-2"></i>
              <div>Total Antrian Hari Ini: <strong><?= (int)$st['total'] ?></strong> 🛳</div>
            </div>
            <div class="alert alert-light d-flex align-items-center mb-0" data-aos="zoom-in" data-aos-delay="350">
              <i class="bi bi-clock-history fs-4 text-primary me-2"></i>
              <div>Sedang Dilayani: <strong><?= (int)$st['dilayani'] ?></strong> ⏰</div>
            </div>
            <div class="alert alert-light d-flex align-items-center mb-0" data-aos="zoom-in" data-aos-delay="400">
              <i class="bi bi-hourglass-split fs-4 text-warning me-2"></i>
              <div>Menunggu: <strong><?= (int)$st['menunggu'] ?></strong> ⌛</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Feature Cards dengan ikon maritim menarik -->
      <div class="row g-3">
        <div class="col-12">
          <div class="card" data-aos="fade-up" data-aos-delay="500">
            <div class="card-body text-center">
              <i class="bi bi-anchor fs-2 text-primary"></i> <!-- Ikon anchor maritim -->
              <h6 class="mt-2 text-primary">Layanan Terpercaya</h6>
              <p class="text-muted mb-0">Proses karantina & pengendalian mutu sesuai standar nasional. ⚓</p>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="card" data-aos="fade-up" data-aos-delay="600">
            <div class="card-body text-center">
              <i class="bi bi-speedometer2 fs-2 text-success"></i> <!-- Ikon speed untuk pelayaran cepat -->
              <h6 class="mt-2 text-success">Pelayanan Cepat</h6>
              <p class="text-muted mb-0">Sistem antrian digital membantu mempercepat proses. 🚢</p>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="card" data-aos="fade-up" data-aos-delay="700">
            <div class="card-body text-center">
              <i class="bi bi-file-earmark-check fs-2 text-purple"></i> <!-- Ikon check untuk dokumen -->
              <h6 class="mt-2 text-purple">Dokumen Lengkap</h6>
              <p class="text-muted mb-0">Kelola dokumen karantina & sertifikat kesehatan dengan rapi. 📄</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<footer class="footer-dark py-4 mt-5" data-aos="fade-up" data-aos-delay="800">
  <div class="container d-flex flex-wrap justify-content-between small">
    <div><strong>BKK Banjarmasin</strong><br>Balai Kekarantinaan Kesehatan Banjarmasin</div>
    <div><strong>Kontak</strong><br><i class="bi bi-geo-alt me-1"></i>Jl. Belitung Darat No.118, Banjarmasin, Kalimantan Selatan 70124<br>
        <i class="bi bi-telephone me-1"></i>Telp: +6282177755115<br>
        <i class="bi bi-envelope me-1"></i>Email: <a href="mailto:balaikarkesbjm@gmail.com">balaikarkesbjm@gmail.com</a></div>
    <div><strong>Jam Layanan</strong><br><i class="bi bi-clock me-1"></i>Setiap Hari<br>
  </div>
  <hr class="border-secondary opacity-25">
  <div class="container text-center small">© <?=date('Y')?> Sistem Antrian Trisakti – BKK Banjarmasin</div>
</footer>

<script>
document.getElementById('tgl').valueAsDate = new Date();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script> <!-- AOS JS -->
<script>
  AOS.init({
    duration: 800, // Durasi animasi smooth
    once: true,    // Animasi hanya sekali saat scroll pertama
    offset: 50     // Trigger 50px sebelum elemen terlihat
  });
</script>
</body>
</html>
