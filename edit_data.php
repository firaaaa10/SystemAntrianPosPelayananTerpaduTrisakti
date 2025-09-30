<?php
require 'db.php';

// Ambil ID antrian yang akan diedit
$id = (int)($_GET['id'] ?? 0);
$q  = mysqli_query($conn, "SELECT * FROM antrian WHERE id=$id");
$data = mysqli_fetch_assoc($q);
if(!$data) die('Data tidak ditemukan');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data yang akan diperbarui
    $perusahaan = mysqli_real_escape_string($conn, $_POST['perusahaan']);
    $kapal = mysqli_real_escape_string($conn, $_POST['kapal']);
    $layanan = mysqli_real_escape_string($conn, $_POST['layanan']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);

    // Update data antrian
    $update = mysqli_query($conn, "UPDATE antrian SET perusahaan='$perusahaan', kapal='$kapal', layanan='$layanan', tanggal='$tanggal' WHERE id=$id");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Antrian</title>
    <!-- Tambahkan link ke CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f5f9;
        }
        .container {
            margin-top: 30px;
        }
        .btn-update {
            background-color: #4CAF50;
            color: white;
        }
        .btn-cancel {
            background-color: #f44336;
            color: white;
        }
        .header-title {
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="container">
    <div class="header-title">Edit Data Antrian</div>
    <div class="form-container">
        <form method="POST">
            <!-- Nama Perusahaan -->
            <div class="mb-3">
                <label for="perusahaan" class="form-label">Nama Perusahaan</label>
                <input type="text" class="form-control" id="perusahaan" name="perusahaan" value="<?= htmlspecialchars($data['perusahaan']) ?>" required>
            </div>

            <!-- Nama Kapal -->
            <div class="mb-3">
                <label for="kapal" class="form-label">Nama Kapal</label>
                <input type="text" class="form-control" id="kapal" name="kapal" value="<?= htmlspecialchars($data['kapal']) ?>" required>
            </div>

            <!-- Jenis Layanan -->
            <div class="mb-3">
                <label for="layanan" class="form-label">Jenis Layanan</label>
                <select class="form-select" id="layanan" name="layanan" required>
                    <option value="COP" <?= ($data['layanan'] == 'COP') ? 'selected' : '' ?>>COP</option>
                    <option value="SSCC/SSCEC" <?= ($data['layanan'] == 'SSCC/SSCEC') ? 'selected' : '' ?>>SSCC/SSCEC</option>
                    <option value="SP3K" <?= ($data['layanan'] == 'SP3K') ? 'selected' : '' ?>>SP3K</option>
                    <option value="PHQC" <?= ($data['layanan'] == 'PHQC') ? 'selected' : '' ?>>PHQC</option>
                    <option value="PHQC 14 HARI" <?= ($data['layanan'] == 'PHQC 14 HARI') ? 'selected' : '' ?>>PHQC 14 HARI</option>
                    <option value="BUKU KESEHATAN" <?= ($data['layanan'] == 'BUKU KESEHATAN') ? 'selected' : '' ?>>BUKU KESEHATAN</option>
                </select>
            </div>

            <!-- Tanggal Pelayanan -->
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Pelayanan</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= htmlspecialchars($data['tanggal']) ?>" required>
            </div>

            <!-- Tombol Update -->
            <button type="submit" class="btn btn-update">Update</button>
            <a href="admin_dashboard.php" class="btn btn-cancel">Batal</a>
        </form>
    </div>
</div>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
