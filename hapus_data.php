<?php
require 'db.php';

// Ambil ID antrian yang akan dihapus
$id = (int)($_GET['id'] ?? 0);

// Hapus data antrian
$delete = mysqli_query($conn, "DELETE FROM antrian WHERE id=$id");

if ($delete) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data!');</script>";
}
?>
