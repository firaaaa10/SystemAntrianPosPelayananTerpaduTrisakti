<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Informasi Layanan – Sistem Antrian Trisakti</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description" content="Informasi layanan dan persyaratan dokumen untuk sistem antrian Trisakti, termasuk jenis layanan seperti COP, SSCC/SSCEC, SP3K, PHQC, dan lainnya beserta dokumen yang diperlukan.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"> <!-- AOS untuk animasi -->
  <style>
    /* Latar belakang gambar dengan efek fixed */
    html, body {
      height: 100%;
      margin: 0;
      background-image: url('assets/latar-belakang.jpg'); /* Path relatif ke gambar */
      background-size: cover;
      background-position: center;
      background-attachment: fixed; /* Efek parallax sederhana */
      background-repeat: no-repeat;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #374151;
      line-height: 1.5;
      position: relative;
    }

    /* Overlay tipis gelap untuk kontras teks (opsional, bisa dihapus jika terlalu gelap) */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.3); /* Overlay gelap 30% untuk readability */
      z-index: -1;
    }

    /* Efek glassmorphism untuk card */
    .card {
      border-radius: 12px; /* Rounded lebih lembut untuk glass effect */
      background: rgba(59, 130, 246, 0.1); /* Transparan biru soft */
      backdrop-filter: blur(10px); /* Efek blur kaca */
      -webkit-backdrop-filter: blur(10px); /* Prefix untuk Safari */
      border: 1px solid rgba(255, 255, 255, 0.2); /* Border transparan putih */
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37); /* Shadow biru gelap */
      transition: all 0.3s ease;
      color: #ffffff; /* Teks putih untuk kontras di atas gambar gelap */
    }
    .card:hover {
      background: rgba(59, 130, 246, 0.2); /* Tingkatkan opacity saat hover */
      backdrop-filter: blur(15px);
      box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.5);
      transform: translateY(-2px); /* Efek lift subtle */
    }
    .card-body {
      color: #ffffff; /* Pastikan teks di card putih */
    }
    .card h5, .card h6 {
      color: #ffffff; /* Judul putih */
    }

    /* Efek glassmorphism untuk tile */
    .tile {
  background: linear-gradient(135deg, rgba(59,130,246,0.52), rgba(56,189,248,0.44));
  -webkit-backdrop-filter: blur(10px) saturate(140%);
  backdrop-filter: blur(10px) saturate(140%);
  border: 2px solid rgba(255,255,255,0.55);
  border-left: 5px solid rgba(255,255,255,0.65);
  border-radius: 12px;
  padding: 1rem;
  transition: all 0.3s ease;
  max-height: 500px;
  overflow-y: auto;
  color: #ffffff;
}
    .tile:hover {
      background: rgba(59, 130, 246, 0.25); /* Tingkatkan opacity hover */
      backdrop-filter: blur(15px);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    }
    .tile h6, .tile p, .tile div {
      color: #ffffff; /* Pastikan semua teks di tile putih */
    }
    .tile .text-muted {
      color: rgba(255, 255, 255, 0.8) !important; /* Muted lebih terang */
    }
    .tile .text-secondary {
      color: rgba(255, 255, 255, 0.7) !important; /* Secondary lebih terang */
    }
    .tile .text-success {
      color: #10b981 !important; /* Hijau tetap */
    }
    .tile .text-primary {
      color: #ffffff !important; /* Biru diganti putih untuk kontras */
    }
    .tile .text-warning {
      color: #f59e0b !important; /* Kuning tetap */
    }

    /* Efek glass untuk alert */
    .alert-warning {
      background: rgba(245, 158, 11, 0.1); /* Transparan kuning soft */
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-left: 4px solid rgba(245, 158, 11, 0.5);
      color: #ffffff; /* Teks putih */
    }
    .alert-warning:hover {
      background: rgba(245, 158, 11, 0.15);
    }

    /* List group item di tile */
    .list-group-item {
      border: none;
      padding: 0.5rem 0;
      transition: background 0.2s ease;
      color: rgba(255, 255, 255, 0.9); /* Teks putih soft */
      background: transparent;
    }
    .list-group-item:hover {
      background: rgba(255, 255, 255, 0.1); /* Hover transparan putih */
    }

    /* Ikon dan animasi */
    h2 {
      color: #ffffff; /* Judul utama putih */
      animation: fadeInDown 1s ease-out;
      text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5); /* Shadow untuk kontras */
    }
    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .bi {
      transition: color 0.2s ease;
      color: rgba(255, 255, 255, 0.8); /* Ikon putih soft */
    }
    .card:hover .bi, .tile:hover .bi {
      color: #ffffff; /* Ikon putih penuh saat hover */
    }

    /* Print optimization - kembali ke putih polos */
    @media print {
      body { 
        background: #fff !important; 
        background-image: none !important;
      }
      body::before { display: none !important; }
      .card, .tile, .alert-warning { 
        background: #fff !important; 
        backdrop-filter: none !important;
        border: 1px solid #000 !important; 
        color: #000 !important; 
        box-shadow: none !important; 
        max-height: none; 
        overflow: visible; 
      }
      .bi { display: none !important; }
      h2 { color: #000 !important; text-shadow: none !important; }
      .text-muted, .text-secondary { color: #666 !important; }
    }

    /* Responsif untuk mobile - kurangi blur jika performa rendah */
    @media (max-width: 768px) {
      .tile, .card {
        backdrop-filter: blur(5px); /* Blur lebih ringan di mobile */
      }
    }
  
/* Card layanan glass kontras */
.card {
  background: linear-gradient(135deg, rgba(59,130,246,0.32), rgba(56,189,248,0.25)) !important;
  -webkit-backdrop-filter: blur(12px) saturate(140%) !important;
  backdrop-filter: blur(12px) saturate(140%) !important;
  border: 1px solid rgba(255,255,255,0.40) !important;
  box-shadow: 0 12px 30px rgba(15,23,42,.24) !important;
  color: #fff !important;
}
.card .card-body { color: #fff !important; }
.card h5, .card h6 { color: #fff !important; }
.card p, .card .text-muted { color: rgba(255,255,255,0.9) !important; }


/* Card layanan lebih jelas untuk lansia */
.card {
  background: linear-gradient(135deg, rgba(59,130,246,0.50), rgba(56,189,248,0.42)) !important;
  -webkit-backdrop-filter: blur(10px) saturate(140%) !important;
  backdrop-filter: blur(10px) saturate(140%) !important;
  border: 2px solid rgba(255,255,255,0.55) !important;
  box-shadow: 0 16px 40px rgba(15,23,42,.30) !important;
}
.card .card-body { font-size: 1.0625rem; }
</style>

<style>
/* === Ikon lebih terlihat (aksesibel) === */
/* Variabel ukuran agar mudah disesuaikan */
:root {
  --icon-bubble-sm: 42px;
  --icon-bubble-lg: 52px;
}
@media (min-width: 992px) {
  :root {
    --icon-bubble-sm: 48px;
    --icon-bubble-lg: 60px;
  }
}

/* Umum: jadikan ikon dalam card/tile tampak jelas */
.card i.bi, .tile i.bi {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: var(--icon-bubble-sm);
  height: var(--icon-bubble-sm);
  font-size: calc(var(--icon-bubble-sm) * 0.58); /* ukuran glyph di dalam bubble */
  border-radius: 999px;
  color: #ffffff !important;
  background: radial-gradient(100% 100% at 30% 30%, rgba(59,130,246,0.95), rgba(37,99,235,0.85));
  box-shadow: 0 4px 12px rgba(2,6,23,0.35), inset 0 1px 0 rgba(255,255,255,0.25);
  filter: saturate(120%);
  margin-bottom: .35rem;
}

/* Banner & footer ikon sedikit lebih besar */
header i.bi, footer i.bi {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: var(--icon-bubble-lg);
  height: var(--icon-bubble-lg);
  font-size: calc(var(--icon-bubble-lg) * 0.56);
  border-radius: 999px;
  color: #ffffff !important;
  background: radial-gradient(100% 100% at 30% 30%, rgba(30,58,138,0.96), rgba(37,99,235,0.92));
  box-shadow: 0 6px 14px rgba(2,6,23,0.45), inset 0 1px 0 rgba(255,255,255,0.25);
  filter: saturate(125%);
}

/* Tombol dengan ikon: beri jarak dan pastikan kontras */
button .bi, .btn .bi {
  margin-right: .35rem;
  filter: drop-shadow(0 1px 1px rgba(0,0,0,0.25));
}

/* Jika ada class warna bawaan (text-primary/secondary/purple), paksa tetap putih */
i.bi.text-primary, i.bi.text-secondary, i.bi.text-purple, i.bi.text-success, i.bi.text-warning { color: #ffffff !important; }
</style>

</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container my-4" data-aos="fade-up" data-aos-duration="1000"> <!-- Animasi lebih lambat -->
  <h2 class="fw-bold mb-4 text-center"><i class="bi bi-ship me-2" aria-hidden="true"></i>Informasi Layanan</h2> <!-- Ikon kapal untuk tema maritim -->

  <!-- Card Layanan dengan animasi (terintegrasi dokumen) -->
  <div class="card mb-4" style="border-top:4px solid rgba(255, 255, 255, 0.3);" data-aos="fade-up" data-aos-delay="100"> <!-- Border atas transparan -->
    <div class="card-body">
      <h5 class="mb-3"><i class="bi bi-anchor me-2 text-primary" aria-hidden="true"></i>Detail Jenis Layanan dan Persyaratan Dokumen</h5> <!-- Ikon jangkar untuk keandalan layanan -->
      <div class="row g-3">
        <?php
          // Data layanan lengkap dengan dokumen persyaratan per layanan
          $services = [
            [
              'code' => 'COP',
              'name' => 'Certificate Of Free Pratique (Sertifikat Bebas Izin Karantina)',
              'description' => 'Sertifikat bebas izin karantina untuk kapal.',

              'required_docs' => [
                'Maritime Declaration of Health',
                'Crew List',
                'Last Port Call',
              ],
              'additional_docs' => [],
              'icon' => 'bi-clipboard2-check',
            ],
            [
              'code' => 'SSCC/SSCEC',
              'name' => 'Ship Sanitation Control Exemption Certificate / Ship Sanitation Control Certificate (Pemeriksaan Sanitasi Kapal)',
              'description' => 'Sertifikat pemeriksaan sanitasi kapal.',

              'required_docs' => [
                'SSCEC/SSCC lama',
                'Surat Ukur untuk Kapal Baru',
              ],
              'additional_docs' => [],
              'icon' => 'bi-shield-check',
            ],
            [
              'code' => 'SP3K',
              'name' => 'Ship\'s Certificate Of Medicine Chest (Pengawasan Obat-obatan dan Alat Kesehatan)',
              'description' => 'Sertifikat pengawasan obat-obatan dan alat kesehatan kapal.',

              'required_docs' => [
                'Sertifikat lama',
                'Surat Ukur untuk Kapal Baru',
              ],
              'additional_docs' => [],
              'icon' => 'bi-capsule-pill',
            ],
            [
              'code' => 'PHQC',
              'name' => 'Port Health Quarantine Clearance (Persetujuan Berlayar Karantina Kesehatan)',
              'description' => 'Persetujuan berlayar karantina kesehatan.',

              'required_docs' => [
                'Maritime Declaration of Health',
                'Crew List',
              ],
              'additional_docs' => [],
              'icon' => 'bi-passport',
            ],
            [
              'code' => 'PHQC 14 HARI',
              'name' => 'Port Health Quarantine Clearance 14 Day (Persetujuan Berlayar Karantina Kesehatan)',
              'description' => 'Persetujuan berlayar karantina kesehatan dengan masa berlaku 14 hari.',

              'required_docs' => [
                'Maritime Declaration of Health',
                'Crew List',
              ],
              'additional_docs' => [],
              'icon' => 'bi-calendar2-check',
            ],
            [
              'code' => 'Buku Kesehatan Kapal',
              'name' => 'Ship\'s Health Book',
              'description' => 'Buku kesehatan kapal.',

              'required_docs' => [],
              'additional_docs' => [],
              'icon' => 'bi-journal-medical',
            ],
          ];

          $delay = 0; // Untuk staggered animation sederhana
          foreach($services as $service):
        ?>
          <div class="col-md-6 col-lg-4">
            <div class="tile h-100" data-aos="fade-up" data-aos-delay="<?= $delay ?>00" data-aos-duration="800"> <!-- Staggered fade-up lambat -->
              <h6 class="mb-1 fw-bold text-primary">
                <i class="bi <?= htmlspecialchars($service['icon']) ?> me-1 fs-6" aria-hidden="true"></i>
                <?= htmlspecialchars($service['code']) ?>
              </h6> <!-- Ikon per tile -->
              <div class="text-uppercase small fw-semibold text-muted"><?= htmlspecialchars($service['name']) ?></div>
              <p class="mb-2 mt-2 text-secondary"><?= htmlspecialchars($service['description']) ?></p>
<?php if (!empty($service['required_docs'])): ?>
                <h6 class="fw-semibold text-primary small mb-1"><i class="bi bi-check-all me-1"></i>Persyaratan Dokumen:</h6>
                <ul class="list-group list-group-flush small mb-2">
                  <?php foreach($service['required_docs'] as $doc): ?>
                    <li class="list-group-item" data-aos="zoom-in" data-aos-delay="<?= $delay + 50 ?>00">
                      <i class="bi bi-check-circle text-success me-2" aria-hidden="true"></i><?= htmlspecialchars($doc) ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <p class="small text-muted fst-italic mb-2">Tidak ada dokumen khusus yang harus disiapkan.</p>
              <?php endif; ?>

              <?php if (!empty($service['additional_docs'])): ?>
                <h6 class="fw-semibold text-warning small mb-1"><i class="bi bi-plus-circle me-1"></i>Dokumen Tambahan (jika diperlukan):</h6>
                <ul class="list-group list-group-flush small">
                  <?php foreach($service['additional_docs'] as $doc): ?>
                    <li class="list-group-item" data-aos="zoom-in" data-aos-delay="<?= $delay + 100 ?>00">
                      <i class="bi bi-file-earmark-text me-2 text-warning" aria-hidden="true"></i><?= htmlspecialchars($doc) ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

            </div>
          </div>
          <?php $delay += 150; // Delay lebih lambat, iterasi ikon ?>
        <?php endforeach; ?>
      </div>

      <!-- Alert umum untuk semua layanan -->
      <div class="alert alert-warning mt-4 small" data-aos="fade-left" data-aos-delay="2200">
        <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i><i class="bi bi-info-circle ms-1 me-1" aria-hidden="true"></i>
        Semua dokumen harus asli atau fotokopi legalisir. Untuk detail persyaratan khusus, silakan hubungi petugas.
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script> <!-- AOS JS -->
<script>
  AOS.init({
    duration: 1000, // Durasi animasi lebih lambat untuk sederhana
    once: true,     // Animasi hanya sekali saat scroll pertama
    offset: 100     // Trigger lebih jauh untuk efek subtle
  });
</script>
</body>
</html>