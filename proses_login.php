<?php
require 'db.php';
session_start();

$u = trim($_POST['username'] ?? '');
$p = trim($_POST['password'] ?? '');

if(!$u || !$p){ header('Location: login.php?err=1'); exit; }

$u_esc = mysqli_real_escape_string($conn, $u);
$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u_esc' LIMIT 1");
if($row = mysqli_fetch_assoc($q)){
  // password disimpan md5 (sesuai seed)
  if ($row['password'] === md5($p)){
    $_SESSION['username'] = $u;
    header('Location: admin_dashboard.php');
    exit;
  }
}
header('Location: login.php?err=1');
