<?php
// Aktifkan error reporting
error_reporting(E_ALL & ~E_DEPRECATED);
ini_set('display_errors', 1);

// Require DB dan autoload
require 'db.php'; // Koneksi database Anda
require_once 'vendor/autoload.php';

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ClearValuesRequest;
use Google\Service\Sheets\ValueRange;

// Filter dari GET
$filterTanggal = $_GET['tanggal'] ?? '';
$filterBulan   = $_GET['bulan']   ?? '';
$debugMode     = $_GET['debug'] ?? 1; // 1 = tampil debug, 0 = hide

$where = '1=1';
$debugWhere = ''; // Untuk debug info

if ($filterTanggal) {
    $safe = mysqli_real_escape_string($conn, $filterTanggal);
    $where .= " AND tanggal = '$safe'";
    $debugWhere .= " (Harian: $filterTanggal)";
    if ($filterBulan) {
        $debugWhere .= " – Skip bulan karena tanggal lebih spesifik";
    }
} elseif ($filterBulan) {
    $safe = mysqli_real_escape_string($conn, $filterBulan);
    $where .= " AND DATE_FORMAT(tanggal, '%Y-%m') = '$safe'";
    $debugWhere .= " (Bulanan: $filterBulan)";
}

// Query dengan DISTINCT
$query = "SELECT DISTINCT nomor_antrian, perusahaan, kapal, layanan, tanggal, waktu_daftar, status 
          FROM antrian 
          WHERE $where 
          ORDER BY waktu_daftar DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    $errorMsg = 'Error query DB: ' . mysqli_error($conn);
    $numRows = 0;
    $previewData = [];
    $debugQuery = $query;
    $testData = []; // Untuk test modal
} else {
    $numRows = mysqli_num_rows($result);
    $previewData = [];
    mysqli_data_seek($result, 0);
    while ($row = mysqli_fetch_assoc($result)) {
        $previewData[] = $row;
    }
    mysqli_data_seek($result, 0);
    $debugQuery = $query;

    // Data untuk test modal (sama seperti preview)
    $testData = $previewData;
}

$credentialsPath = __DIR__ . DIRECTORY_SEPARATOR . 'proyek-magang-473204-9d190fe1a4ae.json';
$success = false;
$errorMsg = '';
$updatedCells = 0;
$lastRow = 0;

if (!file_exists($credentialsPath)) {
    $errorMsg = 'Error: File JSON tidak ditemukan di ' . $credentialsPath;
} else {
    $client = new Client();
    $client->setAuthConfig($credentialsPath);
    $client->addScope(Sheets::SPREADSHEETS);
    $client->setApplicationName('Antrian Trisakti Export');

    $httpClient = new \GuzzleHttp\Client([
        'verify' => true,
        'timeout' => 30,
    ]);
    $client->setHttpClient($httpClient);

    $service = new Sheets($client);
    $spreadsheetId = '1c8CN_6Symu--QreN0nQH41_i4On5thSWER-HeGTt4hA';

    try {
        $accessToken = $client->fetchAccessTokenWithAssertion();
        if (!isset($accessToken['access_token'])) {
            throw new Exception('Gagal dapat access token.');
        }

        $values = [
            ['#', 'Nomor Antrian', 'Perusahaan', 'Kapal', 'Layanan', 'Tanggal', 'Waktu Daftar', 'Status']
        ];

        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $values[] = [
                $no++,
                $row['nomor_antrian'] ?? '',
                $row['perusahaan'] ?? '',
                $row['kapal'] ?? '',
                $row['layanan'] ?? '',
                $row['tanggal'] ?? '',
                $row['waktu_daftar'] ?? '',
                $row['status'] ?? ''
            ];
        }

        if (count($values) == 1) {
            $errorMsg = 'Tidak ada data untuk export sesuai filter. Cek inputan atau isi tabel antrian.';
        } else {
            // Clear Sheet1
            $clearRange = 'Sheet1!A:Z';
            $clearBody = new ClearValuesRequest();
            $service->spreadsheets_values->clear($spreadsheetId, $clearRange, $clearBody);

            // Update data baru
            $lastRow = count($values);
            $range = 'Sheet1!A1:H' . $lastRow;
            $body = new ValueRange(['values' => $values]);
            $params = ['valueInputOption' => 'RAW'];

            $resultUpdate = $service->spreadsheets_values->update($spreadsheetId, $range, $body, $params);
            $updatedCells = $resultUpdate->getUpdatedCells();
            $success = true;
        }

    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
        if (strpos($errorMsg, '403') !== false) {
            $errorMsg .= ' Saran: Share spreadsheet ke antrian@proyek-magang-473204.iam.gserviceaccount.com (Editor access).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Antrian Trisakti - Google Sheets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .export-card { max-width: 1000px; margin: 50px auto; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15); border: none; }
        .export-header { background: linear-gradient(135deg, #4285f4, #34a853); color: white; padding: 1.5rem; border-radius: 0.5rem 0.5rem 0 0; }
        .success-icon { font-size: 3rem; color: #34a853; }
        .error-icon { font-size: 3rem; color: #ea4335; }
        .btn-copy { background: #fbbc04; border: none; color: #000; }
        .btn-copy:hover { background: #fbbc04; transform: scale(1.05); }
        .progress { height: 8px; border-radius: 10px; }
        .badge-filter { background: rgba(255,255,255,0.2); color: white; }
        .preview-table { font-size: 0.9rem; overflow-x: auto; }
        .preview-table th { background-color: #e9ecef; font-weight: 600; }
        .preview-table td { vertical-align: middle; }
        .preview-table .date-highlight { font-weight: bold; color: #0d6efd; }
        .debug-query { background: #f8f9fa; border-left: 4px solid #0d6efd; padding: 10px; font-family: monospace; font-size: 0.85rem; }
        .btn-test-query { background: #6f42c1; color: white; }
        .btn-test-query:hover { background: #5a32a3; }
        .modal-table { font-size: 0.85rem; }
        .modal-table th { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <div class="container">
        <div class="export-card animate__animated <?= $success ? 'animate__bounceIn' : 'animate__fadeIn' ?>">
            <div class="card-header export-header text-center">
                <i class="bi bi-cloud-upload-fill me-2"></i>
                <h2 class="mb-0">Export Antrian Trisakti ke Google Sheets</h2>
                <p class="mb-0 opacity-75">Data sesuai filter yang dipilih akan di-export (Debug: <?= $debugMode ? 'On' : 'Off' ?>)</p>
            </div>
            
            <div class="card-body p-4">
                <!-- Filter Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <span class="badge badge-filter me-1">Filter Tanggal: <?= htmlspecialchars($filterTanggal ?: 'Semua') ?></span>
                        <span class="badge badge-filter">Filter Bulan: <?= htmlspecialchars($filterBulan ?: 'Semua') ?></span>
                        <?php if ($debugWhere): ?>
                            <span class="badge badge-secondary small"><?= htmlspecialchars($debugWhere) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="text-muted"><i class="bi bi-database me-1"></i>Jumlah Data Unik dari DB: <?= $numRows ?? 0 ?> Baris</span>
                        <?php if ($debugMode): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['debug' => 0])) ?>" class="btn btn-sm btn-outline-info ms-2">Hide Debug</a>
                        <?php else: ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['debug' => 1])) ?>" class="btn btn-sm btn-outline-info ms-2">Show Debug</a>
                        <?php endif; ?>
                    </div>
                </div>


                <!-- Preview Data Filtered -->
                <?php if (!empty($previewData) && $numRows > 0): ?>
                    <div class="mb-4">
                        <h5 class="text-primary mb-2"><i class="bi bi-eye me-2"></i>Preview Data Sesuai Filter</h5>
                        <div class="table-responsive preview-table">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nomor Antrian</th>
                                        <th>Perusahaan</th>
                                        <th>Kapal</th>
                                        <th>Layanan</th>
                                        <th>Tanggal</th>
                                        <th>Waktu Daftar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($previewData as $row): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($row['nomor_antrian'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['perusahaan'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['kapal'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['layanan'] ?? '-') ?></td>
                                            <td class="date-highlight"><?= htmlspecialchars($row['tanggal'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['waktu_daftar'] ?? '-') ?></td>
                                            <td><span class="badge bg-<?= ($row['status'] ?? '') == 'Selesai' ? 'success' : 'warning' ?>"><?= htmlspecialchars($row['status'] ?? '-') ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small mt-2">Data di atas unik dan sesuai filter. Semua tanggal harus match (e.g., hanya 2025-09-30 untuk harian). Ini hasil query otomatis – siap export ke Sheets.</p>
                    </div>
                <?php elseif ($numRows == 0): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>Tidak ada data sesuai filter. Coba ubah pilihan tanggal/bulan di dashboard atau cek isi tabel antrian di DB.
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <!-- Sukses State -->
                    <div class="text-center mb-4 animate__animated animate__pulse">
                        <i class="bi bi-check-circle-fill success-icon"></i>
                        <h4 class="text-success mt-3">Export Berhasil!</h4>
                        <p class="text-muted">Sheet dibersihkan dan diisi ulang dengan data preview sesuai filter (otomatis tanpa duplikat).</p>
                        
                        <div class="progress mb-3 mx-auto" style="width: 70%;">
                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%;"></div>
                        </div>
                        <p class="text-success"><strong>Updated <?= $updatedCells ?> cells</strong> di Sheet1 (Range: Sheet1!A1:H<?= $lastRow ?>)</p>
                        <p class="text-success">Jumlah baris data: <?= $lastRow - 1 ?> (Unik, sesuai filter)</p>
                    </div>

                <?php else: ?>
                    <!-- Error State -->
                    <div class="text-center mb-4 animate__animated animate__shakeX">
                        <i class="bi bi-exclamation-triangle-fill error-icon"></i>
                        <h4 class="text-danger mt-3">Export Gagal!</h4>
                        <p class="text-muted">Terjadi kesalahan saat proses export. Cek koneksi Google API atau permission.</p>
                        <div class="alert alert-danger mt-3">
                            <strong>Error:</strong> <?= htmlspecialchars($errorMsg) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card-footer bg-light text-center p-3">
                <?php if ($success): ?>
                    <?php $sheetUrl = "https://docs.google.com/spreadsheets/d/$spreadsheetId/edit"; ?>
                    <div class="mb-3">
                        <a href="<?= $sheetUrl ?>" target="_blank" class="btn btn-primary btn-lg me-2">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Buka Spreadsheet di Google Sheets
                        </a>
                        <button class="btn btn-copy btn-lg" onclick="copyLink('<?= $sheetUrl ?>')">
                            <i class="bi bi-copy me-2"></i>Copy Link
                        </button>
                    </div>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="alert alert-info">
                                <h6><i class="bi bi-info-circle me-2"></i>Cara Verifikasi & Download File Lokal:</h6>
                                <ol class="mb-0">
                                    <li>Buka link Sheets – data harus sesuai preview (hanya tanggal filter, tanpa campur/duplikat).</li>
                                    <li>Verifikasi kolom "Tanggal": Semua match filter (e.g., 2025-09-30).</li>
                                    <li>Download: File > Download > <strong>Microsoft Excel (.xlsx)</strong> atau <strong>CSV</strong>
                                                                        untuk file lokal.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <hr class="my-3">
                <a href="admin_dashboard.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Test Query Otomatis (Verifikasi DB Real-Time) -->
    <div class="modal fade" id="testModal" tabindex="-1" aria-labelledby="testModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="testModalLabel">
                        <i class="bi bi-database-check me-2"></i>Test Query Otomatis: Verifikasi Data DB
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Ini hasil eksekusi query langsung dari DB (sama seperti preview). Tidak perlu phpMyAdmin – otomatis 100%!</p>
                    <?php if (!empty($testData)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered modal-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nomor Antrian</th>
                                        <th>Perusahaan</th>
                                        <th>Kapal</th>
                                        <th>Layanan</th>
                                        <th>Tanggal (Filter Match)</th>
                                        <th>Waktu Daftar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($testData as $row): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($row['nomor_antrian'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['perusahaan'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['kapal'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['layanan'] ?? '-') ?></td>
                                            <td class="date-highlight"><?= htmlspecialchars($row['tanggal'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($row['waktu_daftar'] ?? '-') ?></td>
                                            <td><span class="badge bg-<?= ($row['status'] ?? '') == 'Selesai' ? 'success' : 'warning' ?>"><?= htmlspecialchars($row['status'] ?? '-') ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle me-2"></i><strong>Verifikasi Sukses!</strong> <?= count($testData) ?> row unik ditemukan sesuai filter. Data siap export ke Sheets (tanpa duplikat).
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>Tidak ada data di DB sesuai query. Cek filter atau isi tabel antrian.
                        </div>
                    <?php endif; ?>
                    <hr>
                    <small class="text-muted">Query yang dijalankan: <code><?= htmlspecialchars($debugQuery ?? '') ?></code></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <?php if ($success): ?>
                        <a href="<?= $sheetUrl ?>" target="_blank" class="btn btn-success">Buka Sheets (Sudah Export)</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyLink(url) {
            navigator.clipboard.writeText(url).then(function() {
                // Feedback sukses
                const btn = event.target.closest('button');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check-lg me-2" style="color: green;"></i>Link Disalin!';
                btn.classList.remove('btn-copy');
                btn.classList.add('btn-success');
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-copy');
                }, 2000);
            }).catch(function(err) {
                alert('Gagal copy link: ' + err);
            });
        }

        // Auto-open modal jika ada parameter test=1 (opsional, untuk test langsung)
        <?php if (isset($_GET['test']) && $_GET['test'] == 1): ?>
            document.addEventListener('DOMContentLoaded', function() {
                var testModal = new bootstrap.Modal(document.getElementById('testModal'));
                testModal.show();
            });
        <?php endif; ?>
    </script>
</body>
</html>
