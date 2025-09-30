<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_antrian';

// db.php
$dsn = 'mysql:host=localhost;dbname=db_antrian;charset=utf8mb4';
$db_user = 'root';
$db_pass = '';
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$pdo = new PDO($dsn, $db_user, $db_pass, $options);

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
  die('Koneksi gagal: '.mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');


