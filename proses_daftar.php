<?php
require 'db.php';

$perusahaan = trim($_POST['perusahaan'] ?? '');
$kapal      = trim($_POST['kapal'] ?? '');
$layanan    = $_POST['layanan'] ?? '';
$tanggal    = $_POST['tanggal'] ?? '';

if($perusahaan && $kapal && $layanan && $tanggal){
  // hitung jumlah antrian hari itu per layanan
  $cek = mysqli_query($conn,
    "SELECT COUNT(*) c FROM antrian 
     WHERE tanggal='$tanggal' AND layanan='$layanan'");
  $urut = (int)mysqli_fetch_assoc($cek)['c'] + 1;

  $nomor = strtoupper(str_replace(' ','',$layanan))."-".date('Ymd',strtotime($tanggal))."-".str_pad($urut,3,'0',STR_PAD_LEFT);

  $stmt = mysqli_prepare($conn,
    "INSERT INTO antrian(nomor_antrian,perusahaan,kapal,layanan,tanggal) 
     VALUES(?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, 'sssss',
    $nomor,$perusahaan,$kapal,$layanan,$tanggal);
  mysqli_stmt_execute($stmt);
  $id = mysqli_insert_id($conn);
  mysqli_stmt_close($stmt);

  header("Location: print_ticket.php?id=$id");
} else {
  header('Location: index.php?err=1');
}
