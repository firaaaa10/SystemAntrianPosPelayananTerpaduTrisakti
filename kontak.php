<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kontak & Lokasi – Sistem Antrian Trisakti</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- Vendor CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    /* ====== Latar global (selaras login) ====== */
    body{
      background-image:
        linear-gradient(rgba(11,82,116,.45), rgba(11,82,116,.45)),
        url('assets/latar-belakang.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #0f172a;
    }

    /* ====== Hero Banner “Selamat Datang …” ====== */
    .hero-wrap{
      max-width: 1200px;
      margin: 18px auto 0;
      padding: 0 16px;
    }
    .hero-banner{
      position: relative;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 16px 40px rgba(16,34,84,.35);
      background: #0b2740;
    }
    .hero-banner .hero-bg{
      position: absolute; inset:0;
      background-image: url('assets/benner-trisakti12.jpg'); /* ganti jika perlu */
      background-size: cover; background-position: center;
      filter: saturate(105%) contrast(105%) brightness(95%);
    }
    .hero-overlay{
      position: absolute; inset:0;
      background: linear-gradient(180deg, rgba(3,7,18,.35), rgba(2,6,23,.55));
      backdrop-filter: blur(1.5px);
    }
    .hero-content{
      position: relative; z-index: 2;
      padding: 56px 24px;
      text-align: center;
      color: #fff;
      text-shadow: 0 2px 12px rgba(0,0,0,.45);
    }
    .hero-title{ color:#fff; font-weight:800; font-size:clamp(22px,3.2vw,40px); line-height:1.15; }
    .hero-subtitle{ color:#e6f0ff; font-size:clamp(14px,1.2vw,18px); opacity:.95; }

    /* ====== Judul halaman (Kontak & Lokasi) ====== */
    .page-hero{
      padding: 36px 0 16px; text-align: center;
    }
    .page-hero h1{
      font-weight: 900; color: #ffffff;
      text-shadow: 0 2px 10px rgba(0,0,0,.25); margin-bottom: .25rem;
    }
    .page-hero p{ color:#e0f2fe; text-shadow: 0 1px 6px rgba(0,0,0,.18); margin:0; }

    /* ====== Semua card kaca biru ====== */
    .card{
      position: relative;
      background: rgba(30, 98, 184, 0.36);              /* biru transparan */
      border: 1px solid rgba(255,255,255,0.14);
      backdrop-filter: blur(14px) saturate(120%);
      -webkit-backdrop-filter: blur(14px) saturate(120%);
      border-radius: 16px;
      box-shadow: 0 12px 32px rgba(16,34,84,.28);
      overflow: hidden;
      color: #e9f2ff;
    }
    .card::after{ /* ratakan tone agar tak belang */
      content:""; position:absolute; inset:0;
      background: linear-gradient(180deg, rgba(255,255,255,.02), rgba(0,0,0,.10));
      pointer-events:none;
    }
    .card-header{
      position: relative; z-index: 1;
      border-bottom: 1px solid rgba(255,255,255,.14);
      color: #fff; font-weight: 800; letter-spacing: .2px;
    }
    .card-head-blue{  background: linear-gradient(135deg,#2f66f5,#1d4ed8); }
    .card-head-green{ background: linear-gradient(135deg,#16a34a,#0b8a40); }

    .card-body{ position: relative; z-index: 1; }
    .card-body .fw-semibold{ color:#fff; }

    /* Icon list */
    .list-icon{
      width: 32px; height: 32px;
      display: inline-flex; align-items: center; justify-content: center;
      color:#123b9b; background: rgba(255,255,255,.82);
      border-radius: 9px; margin-right:.6rem; border:1px solid rgba(255,255,255,.2);
      flex: 0 0 32px;
    }

    /* Badge */
    .badge-soft{
      background: rgba(255,255,255,.12);
      border:1px solid rgba(255,255,255,.22);
      border-radius:999px; padding:.5rem .75rem; font-weight:700; color:#fff;
      backdrop-filter: blur(4px);
    }

    /* Map */
    .map-embed{
      width:100%; min-height:320px; border:0; border-radius:12px;
      box-shadow: 0 6px 18px rgba(0,0,0,.18);
    }

  /* Pastikan card Admin berada di tengah */
.team-card {
  display: flex;
  justify-content: center; /* Memusatkan secara horizontal */
  align-items: center; /* Memusatkan secara vertikal */
  text-align: center; /* Memusatkan teks di dalam card */
  margin: 0 auto; /* Menambahkan margin otomatis untuk memusatkan */
  padding: 20px; 
  border-radius: 14px;
}
  

    /* Tim Layanan */
    .team-card{ text-align:center; padding:20px; border-radius:14px; }
    .team-photo{
      width:80px; height:80px; border-radius:50%; object-fit:cover; margin-bottom:12px;
      border:3px solid rgba(255,255,255,.6);
    }
    .team-name{ font-weight:700; color:#fff; }
    .team-role{ color:#cbd5e1; font-size:.9rem; }

    .footer-note{ color:#eef2ff; text-shadow:0 1px 6px rgba(0,0,0,.18); }

    @media (max-width: 768px){
      .hero-content{ padding: 44px 18px; }
      .page-hero{ padding: 28px 0 12px; }
    }
  </style>

<style>
.map-preview { background: #0b1220; }
.map-preview img { filter: saturate(105%); }
.map-preview .btn { backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
.top-2 { top: .5rem; } .start-2 { left: .5rem; }
</style>

</head>
<body>

<?php include 'navbar.php'; ?>

<!-- HERO BANNER: Selamat Datang -->
<div class="hero-wrap" data-aos="fade-down">
  <div class="hero-banner">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h2 class="hero-title">Selamat Datang di Balai Kekarantinaan Kesehatan Banjarmasin</h2>
      <p class="hero-subtitle">Lokasi Strategis di Pelabuhan Banjarmasin</p>
    </div>
  </div>
</div>

<!-- Judul Halaman -->
<section class="page-hero" data-aos="fade-down" data-aos-delay="120">
  <h1>Kontak & Lokasi</h1>
  <p>Hubungi kami untuk informasi lebih lanjut</p>
</section>

<div class="container pb-5">
  <div class="row g-4">
    <!-- Informasi Kontak -->
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="160">
      <div class="card h-100">
        <div class="card-header card-head-blue">
          <i class="bi bi-info-circle me-2"></i>Informasi Kontak
        </div>
        <div class="card-body">
          <div class="mb-3 d-flex">
            <span class="list-icon"><i class="bi bi-mailbox"></i></span>
            <div>
              <div class="fw-semibold">Alamat</div>
              <div>Jl. Belitung Darat No.118, Banjarmasin, Kalimantan Selatan 70124</div>
            </div>
          </div>

          <div class="mb-3 d-flex">
            <span class="list-icon"><i class="bi bi-telephone"></i></span>
            <div>
              <div class="fw-semibold">Telepon</div>
              <div>+6282177755115</div>
            </div>
          </div>

          <div class="mb-3 d-flex">
            <span class="list-icon"><i class="bi bi-whatsapp"></i></span>
            <div>
              <div class="fw-semibold">WhatsApp</div>
              <div>+6282177755115</div>
            </div>
          </div>

          <div class="mb-3 d-flex">
            <span class="list-icon"><i class="bi bi-envelope"></i></span>
            <div>
              <div class="fw-semibold">Email</div>
              <div>balaikarkesbjm@gmail.com</div>
            </div>
          </div>

          <div class="mt-3">
            <span class="badge-soft me-2"><i class="bi bi-shield-lock me-1"></i>WBK/WBBM</span>
            <span class="badge-soft"><i class="bi bi-patch-check me-1"></i>Layanan 24 Jam</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Lokasi & Petunjuk Arah -->
<div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
  <div class="card h-100">
    <div class="card-header card-head-green">
      <i class="bi bi-geo-alt me-2"></i>Lokasi & Petunjuk Arah
    </div>
    <div class="card-body">
      
<div class="map-preview position-relative rounded-4 overflow-hidden shadow-sm" role="img" aria-label="Pratinjau lokasi di Google Maps">
  <img src="assets/map-sample.jpg" alt="Pratinjau peta lokasi BKK Banjarmasin" class="w-100 d-block" style="height: 360px; object-fit: cover;">
  <a href="https://maps.app.goo.gl/v9aFRMQcE4CvAbhH8" target="_blank" rel="noopener noreferrer"
     class="btn btn-light btn-sm position-absolute top-2 start-2 m-3 shadow">
    Lihat peta lebih besar
  </a>
  <a href="https://maps.app.goo.gl/v9aFRMQcE4CvAbhH8" target="_blank" rel="noopener noreferrer"
     class="stretched-link" aria-label="Buka lokasi di Google Maps"></a>
</div>


      <!-- Petunjuk Arah Detail -->
      <h6 class="fw-semibold text-primary mb-2" data-aos="fade-right" data-aos-delay="300">
        <i class="bi bi-compass me-1"></i>Petunjuk Arah:
      </h6>
      <p class="mb-1 small" data-aos="fade-right" data-aos-delay="350">
        <i class="bi bi-airplane me-2 text-primary"></i><strong>Dari Bandara Syamsudin Noor:</strong><br>
        Keluar bandara menuju Jl. A. Yani ke arah barat → ikuti hingga persimpangan Jl. Belitung Darat → belok kiri ke No.118, dekat kawasan perumahan Belitung Selatan.
      </p>
      <p class="mb-1 small" data-aos="fade-right" data-aos-delay="400">
        <i class="bi bi-geo-alt me-2 text-primary"></i><strong>Dari Terminal Km. 6:</strong><br>
        Naik angkot atau ojek ke arah barat melalui Jl. A. Yani → lanjut ke Kec. Banjarmasin Barat → tiba di Jl. Belitung Darat No.118, dekat fasilitas kesehatan pelabuhan.
      </p>
      <p class="mb-3 small" data-aos="fade-right" data-aos-delay="450">
        <i class="bi bi-house me-2 text-success"></i><strong>Patokan:</strong>
        Dekat Jl. A. Yani dan kawasan Bandara Syamsudin Noor, bersebelahan dengan fasilitas kesehatan seperti Dinas Kesehatan Provinsi Kalimantan Selatan.
      </p>
      <p class="mb-1 small" data-aos="fade-right" data-aos-delay="500">
        <i class="bi bi-geo-alt me-2 text-primary"></i><strong>Dari Lampu Merah Pasar Lama:</strong><br>
        Lurus masuk ke jalan Belitung → Sebelah kanan.
      </p>
      <p class="mb-1 small" data-aos="fade-right" data-aos-delay="550">
        <i class="bi bi-house me-2 text-primary"></i><strong>Patokan: </strong><br>
        Seberang Super Market 888, belakang Dinas Kesehatan Provinsi Kalimantan Selatan.
      </p>
    </div>
  </div>
</div>


  <!-- Tim Layanan -->
  <div class="mt-5" data-aos="fade-up" data-aos-delay="240">
    <h3 class="text-center text-white mb-4"><i class="bi bi-people me-2"></i>Tim Layanan</h3>
      <div class="col-md-4">
        <div class="card team-card h-100">
          <img src="assets/Logo-BKK-2benar.png" alt="Foto Siti" class="team-photo">
          <div class="team-name">Admin</div>
          <div class="team-role"> Balai Karkes Banjarmasin Admin</div>
          <p class="mb-2"><i class="bi bi-telephone"></i> +62 821-7775-5115</p>
          <p class="mb-0"><i class="bi bi-envelope"></i> balaikarkesbjm@gmail.com</p>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="https://wa.me/6282177755115?text=Halo,%20saya%20ingin%20bertanya%20tentang%20layanan%20Anda" class="btn btn-success btn-lg">
        <i class="bi bi-whatsapp me-1"></i> Hubungi Sekarang via WhatsApp
      </a>
    </div>
  </div>

  <!-- Catatan bawah -->
  <div class="text-center mt-5 footer-note" data-aos="fade-up" data-aos-delay="260">
    <i class="bi bi-shield-check me-1"></i>Zona Integritas BKK Kelas I Banjarmasin – WBK/WBBM
  </div>
</div>

<!-- Vendor JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 900, once: true, offset: 100 });
</script>
</body>
</html>
