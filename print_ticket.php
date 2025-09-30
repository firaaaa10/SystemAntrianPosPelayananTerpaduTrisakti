<?php
require 'db.php';

// Sanitize ID
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?error=no_id');
    exit;
}

// Prepared statement for security
$stmt = mysqli_prepare($conn, "SELECT * FROM antrian WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header('Location: index.php?error=not_found');
    exit;
}

// Validate and format date
$tanggal = !empty($data['tanggal']) ? date('d-m-Y', strtotime($data['tanggal'])) : 'Tanggal tidak tersedia';
$cetak_time = date('d-m-Y H:i');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Tiket Antrian - BKK Banjarmasin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* ====== Preview di layar (latar halaman subtle biru pucat) ====== */
        html, body {
            height: 100%;
            margin: 0;
            background: linear-gradient(to bottom, #dbeafe 0%, #bfdbfe 50%, #f8fafc 100%); /* Gradasi biru pucat ke abu netral */
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: #111827;
            line-height: 1.4;
            position: relative;
        }
        /* Pola gelombang laut di body preview - subtle */
        html::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                repeating-linear-gradient(
                    90deg,
                    transparent,
                    transparent 12px,
                    rgba(59, 130, 246, 0.04) 12px, /* Garis biru sangat tipis */
                    rgba(59, 130, 246, 0.04) 14px
                ),
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 20px,
                    rgba(0, 0, 0, 0.02) 20px, /* Garis abu vertikal minimal */
                    rgba(0, 0, 0, 0.02) 22px
                );
            z-index: -1;
            opacity: 0.4; /* Sangat subtle */
        }

        /* Kertas tiket 80mm - latar putih polos */
        .ticket {
            width: 80mm;
            background: #ffffff; /* Putih polos tetap */
            margin: 20px auto;
            padding: 8mm 6mm;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); /* Shadow biru pucat lembut */
            border-radius: 8px;
            max-width: 80mm;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            border: 1px solid #d1d5db; /* Border abu tipis */
        }

        .header { 
            text-align: center; 
            margin-bottom: 4mm;
            padding: 3mm 0;
            border-bottom: 1px solid #bfdbfe; /* Garis biru pucat */
            background: linear-gradient(to bottom, #3b82f6, #60a5fa); /* Gradasi biru soft */
            color: #ffffff;
            border-radius: 6px 6px 0 0;
        }
        .header img { 
            max-height: 12mm; 
            max-width: 80%; 
            height: auto; 
            margin-bottom: 2mm;
            filter: brightness(1.05); /* Logo sedikit lebih cerah, tapi subtle */
        }
        .header .brand { 
            font-weight: 700; 
            font-size: 14pt;
            color: #ffffff;
            margin: 1mm 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-shadow: 0 1px 1px rgba(0,0,0,0.1); /* Shadow minimal */
        }
        .header .brand::before {
            content: '⚓ ';
            font-size: 14pt;
            color: #ffffff; /* Ikon putih */
        }
        .header small { 
            color: #f0f9ff; /* Biru sangat pucat */
            font-size: 10pt;
            font-style: italic;
            display: block;
            margin-top: 1mm;
        }

        hr {
            border: 0; 
            border-top: 1px dashed #bfdbfe; /* Dashed biru pucat */
            margin: 4mm 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #bfdbfe, transparent); /* Gradasi subtle */
        }

        h2 { 
            margin: 2mm 0 1mm; 
            font-size: 12pt;
            font-weight: 600; 
            color: #3b82f6; /* Biru soft */
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
            background: rgba(219, 234, 254, 0.5); /* Biru pucat transparan */
            padding: 1mm 2mm;
            border-radius: 4px;
            border-left: 2px solid #bfdbfe; /* Garis biru pucat kiri */
        }
        h2::before {
            content: '🚢 ';
            font-size: 12pt;
            color: #60a5fa; /* Ikon biru muda */
            margin-right: 2px;
        }

        .num { 
            font-size: 24pt;
            font-weight: 800; 
            font-family: 'Courier New', monospace; 
            margin: 3mm 0; 
            text-align: center;
            background: rgba(59, 130, 246, 0.1); /* Biru sangat tipis */
            color: #3b82f6; /* Teks biru soft */
            border: 1px solid #bfdbfe; /* Border biru pucat */
            border-radius: 6px;
            padding: 3mm 2mm;
            word-break: break-word;
            hyphens: auto;
            line-height: 1.1;
            letter-spacing: 1px;
            text-shadow: none; /* Tanpa shadow untuk subtle */
        }
        .num::before {
            content: 'Nomor Antrian: ';
            font-size: 12pt;
            font-weight: normal;
            display: block;
            margin-bottom: 1mm;
            color: #60a5fa; /* Label biru muda */
        }

        .meta { 
            font-size: 10pt;
            margin: 4mm 0; 
            text-align: center;
            line-height: 1.5;
            background: rgba(255, 255, 255, 0.8); /* Putih transparan */
            padding: 2mm;
            border-radius: 4px;
            border: 1px solid #d1d5db; /* Border abu tipis */
        }
        .meta .item {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2mm 0;
            min-height: 12pt;
        }
        .meta .icon {
            font-size: 11pt;
            margin-right: 3px;
            min-width: 12pt;
            text-align: center;
            color: #60a5fa; /* Ikon biru muda */
        }
        .meta .label {
            font-weight: 500;
            color: #3b82f6; /* Label biru soft */
            margin-right: 2px;
            white-space: nowrap;
        }
        .meta .value {
            color: #111827;
            flex: 1;
            word-break: break-word;
            hyphens: auto;
        }
        .meta .item:empty { display: none; }

        .footer { 
            text-align: center; 
            font-size: 9pt;
            color: #6b7280; 
            margin-top: 4mm;
            padding: 2mm 0;
            border-top: 1px solid #bfdbfe; /* Garis biru pucat atas */
            line-height: 1.4;
            background: rgba(255, 255, 255, 0.8); /* Putih transparan */
            border-radius: 0 0 6px 6px;
            color: #60a5fa; /* Teks biru muda */
        }
        .footer strong {
            color: #3b82f6; /* Strong biru soft */
            display: block;
            font-size: 10pt;
            margin-bottom: 1mm;
            font-weight: 600;
        }
        .footer::before {
            content: '📋 ';
            font-size: 10pt;
            display: block;
            margin-bottom: 1mm;
            color: #bfdbfe; /* Ikon biru pucat */
        }

        /* Tombol - warna subtle */
        .actions { 
            text-align: center; 
            margin: 16px 0; 
        }
        .actions a, .actions button {
            font-size: 12pt; 
            padding: 8px 16px; 
            border-radius: 6px; 
            border: 1px solid #bfdbfe; /* Border biru pucat */
            background: rgba(219, 234, 254, 0.5); /* Biru pucat transparan */
            cursor: pointer; 
            text-decoration: none; 
            color: #3b82f6; 
            display: inline-block; 
            margin: 0 8px;
            transition: all 0.2s;
        }
        .actions button { 
            background: linear-gradient(to right, #3b82f6, #60a5fa); /* Gradasi biru soft */
            color: #ffffff; 
            border-color: #bfdbfe;
            text-shadow: none;
        }
        .actions button:hover, .actions a:hover {
            background: #3b82f6; /* Biru sedikit lebih gelap */
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2); /* Shadow subtle */
        }

        /* ====== Aturan saat PRINT (latar putih polos untuk ticket dan halaman) ====== */
        @media print {
            html, body {
                width: 80mm;
                background: #fff !important; /* Putih polos */
                margin: 0;
                padding: 0;
                font-size: 10pt;
                line-height: 1.3;
            }
            html::before {
                display: none !important;
            }
            .ticket {
                width: 80mm;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                page-break-after: auto;
                padding: 6mm 5mm;
                background: #fff !important; /* Putih polos */
                border: 1px solid #000 !important;
                box-sizing: border-box;
                font-family: Arial, sans-serif;
            }
            .header { 
                background: #f5f5f5 !important; /* Abu muda */
                color: #000 !important;
                border-bottom: 1px solid #000 !important;
                padding-bottom: 2mm;
                margin-bottom: 3mm;
                border-radius: 0;
            }
            .header .brand { 
                color: #000 !important;
                font-size: 12pt;
                text-shadow: none;
            }
            .header .brand::before { 
                content: '* ';
                color: #000 !important;
            }
            .header small { 
                color: #333 !important;
                font-size: 9pt;
            }
            .header img {
                filter: none;
            }
            h2 { 
                color: #000 !important;
                font-size: 11pt;
                margin: 2mm 0;
                background: #fafafa !important;
                border-left: 2px solid #000 !important;
                padding: 1mm 2mm;
            }
            h2::before { 
                content: '* ';
                color: #000 !important;
                margin-right: 2px;
            }
            .num { 
                font-size: 20pt;
                color: #000 !important;
                background: #fff !important;
                border: 1px solid #000 !important;
                padding: 2mm 3mm;
                margin: 2mm 0 3mm;
                text-shadow: none;
            }
            .num::before { 
                content: 'Nomor Antrian: ';
                color: #000 !important;
                font-size: 10pt;
                display: block;
                margin-bottom: 0.5mm;
            }
            .meta { 
                font-size: 9pt;
                margin: 3mm 0;
                color: #000 !important;
                background: #fff !important;
                border: 1px solid #333 !important;
                padding: 2mm;
            }
            .meta .item {
                justify-content: center;
                margin: 1.5mm 0;
            }
            .meta .icon {
                color: #000 !important;
                font-size: 10pt;
                margin-right: 2px;
            }
            .meta .label {
                color: #000 !important;
            }
            .meta .value {
                color: #000 !important;
            }
            .footer { 
                color: #333 !important;
                border-top: 1px solid #000 !important;
                font-size: 8pt;
                margin-top: 3mm;
                background: #fff !important;
            }
            .footer strong {
                color: #000 !important;
                font-size: 9pt;
            }
            .footer::before { 
                content: '* ';
                color: #000 !important;
            }
            hr {
                border-top: 1px dashed #000 !important;
                margin: 3mm 0;
                background: linear-gradient(to right, transparent, #000, transparent) !important;
            }
            .actions { display: none !important; }
        }

        /* Ukuran halaman & margin printer */
        @page {
            size: 80mm auto;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>

<div class="ticket">
    <div class="header">
        <img src="assets/logo.jpeg" alt="Logo BKK Banjarmasin" onerror="this.style.display='none'"><br>
        <div class="brand">BKK Banjarmasin</div>
        <small>Sistem Antrian Trisakti Pelabuhan</small>
    </div>

    <hr>

    <h2><?= htmlspecialchars($data['layanan'] ?? 'Layanan Tidak Tersedia') ?></h2>
    <div class="num"><?= htmlspecialchars($data['nomor_antrian'] ?? 'N/A') ?></div>

    <div class="meta">
        <?php if (!empty($data['perusahaan'])): ?>
            <div class="item">
                <span class="icon">🏢</span>
                <span class="label">Perusahaan:</span>
                <span class="value"><?= htmlspecialchars($data['perusahaan']) ?></span>
            </div>
        <?php endif; ?>
        <?php if (!empty($data['kapal'])): ?>
            <div class="item">
                <span class="icon">🛳</span>
                <span class="label">Kapal:</span>
                <span class="value"><?= htmlspecialchars($data['kapal']) ?></span>
            </div>
        <?php endif; ?>
        <div class="item">
            <span class="icon">📅</span>
            <span class="label">Tanggal:</span>
            <span class="value"><?= $tanggal ?></span>
        </div>
    </div>

    <hr>

    <div class="footer">
        <strong>Selamat Berlayar! Terima Kasih</strong>
        Cetak: <?= $cetak_time ?> &nbsp;•&nbsp; Mohon simpan tiket ini sebagai bukti antrian
    </div>
</div>

<div class="actions">
    <button onclick="window.print()">🖨 Cetak Tiket</button>
    <a href="index.php">Kembali ke Antrian</a>
</div>

</body>
</html>
