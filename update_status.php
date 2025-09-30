<?php
require 'db.php';
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['username'])){
  echo json_encode(['ok'=>false,'err'=>'unauth']);
  exit;
}
$id = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$allowed = ['Menunggu','Dilayani','Selesai'];

if(!$id || !in_array($status,$allowed)){
  echo json_encode(['ok'=>false]); exit;
}

$stmt = mysqli_prepare($conn, "UPDATE antrian SET status=? WHERE id=?");
mysqli_stmt_bind_param($stmt, 'si', $status, $id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

echo json_encode(['ok'=>$ok?true:false]);