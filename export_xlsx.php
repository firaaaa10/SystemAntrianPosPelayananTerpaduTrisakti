<?php
require 'db.php'; // Koneksi DB Anda
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil parameter filter (sama seperti dashboard)
$filterTanggal = $_GET['tanggal'] ?? '';
$filterBulan   = $_GET['bulan']   ?? '';

$where = '1=1';
if ($filterTanggal) {
    $safe = mysqli_real_escape_string($conn, $filterTanggal);
    $where .= " AND tanggal = '$safe'";
}
if ($filterBulan) {
    $safe = mysqli_real_escape_string($conn, $filterBulan);
    $where .= " AND DATE_FORMAT(tanggal, '%Y-%m') = '$safe'";
}

$query = "SELECT * FROM antrian WHERE $where ORDER BY waktu_daftar DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Error query: ' . mysqli_error($conn));
}

// Buat spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header
$sheet->setCellValue('A1', '#');
$sheet->setCellValue('B1', 'Nomor Antrian');
$sheet->setCellValue('C1', 'Perusahaan');
$sheet->setCellValue('D1', 'Kapal');
$sheet->setCellValue('E1', 'Layanan');
$sheet->setCellValue('F1', 'Tanggal');
$sheet->setCellValue('G1', 'Waktu Daftar');
$sheet->setCellValue('H1', 'Status');

// Data
$no = 1;
$row = 2;
while ($data = mysqli_fetch_assoc($result)) {
    $sheet->setCellValue('A' . $row, $no++);
    $sheet->setCellValue('B' . $row, $data['nomor_antrian']);
    $sheet->setCellValue('C' . $row, $data['perusahaan']);
    $sheet->setCellValue('D' . $row, $data['kapal']);
    $sheet->setCellValue('E' . $row, $data['layanan']);
    $sheet->setCellValue('F' . $row, $data['tanggal']);
    $sheet->setCellValue('G' . $row, $data['waktu_daftar']);
    $sheet->setCellValue('H' . $row, $data['status']);
    $row++;
}

// Auto-size columns
foreach (range('A', 'H') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output file
$filename = 'antrian_trisakti_' . date('Y-m-d') . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>