<?php
require_once "config/config.php";
require_once "services/ApiService.php";

if (!isset($_SESSION['token'])) {
    die("Silakan login dulu");
}

/* =========================
   AMBIL FILTER TANGGAL
========================= */
$start = $_GET['start'] ?? '';
$end   = $_GET['end'] ?? '';

$query = '';
if ($start && $end) {
    $query = "?start=$start&end=$end";
}

/* =========================
   PANGGIL API LAPORAN
========================= */
$response = ApiService::request(
    "/api/reports" . $query,
    "GET",
    null,
    $_SESSION['token']
);

/* =========================
   VALIDASI RESPONSE
========================= */
$reports = [];
$totalTransaksi = 0;
$totalPendapatan = 0;

if (is_array($response) && isset($response[0])) {
    $reports = $response;
    $totalTransaksi = count($reports);

    foreach ($reports as $r) {
        if (!is_array($r)) continue;
        $totalPendapatan += (float) ($r['total'] ?? 0);
    }
} elseif (isset($response['success']) && $response['success'] === false) {
    echo "<div style='color:red'>API Error: {$response['message']}</div>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan | Aplikasi Kasir</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .navbar{background:#007bff;color:#fff;padding:15px;}
        .container{padding:20px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th,td{padding:10px;border:1px solid #ddd;text-align:center;}
        th{background:#f1f1f1;}
        .filter-box{
            background:#fff;
            padding:15px;
            margin-bottom:15px;
            border:1px solid #ddd;
            display:flex;
            gap:10px;
            align-items:center;
        }
        .summary{
            display:flex;
            gap:20px;
            margin-bottom:15px;
        }
        .card{
            background:#fff;
            padding:15px;
            border-radius:6px;
            box-shadow:0 2px 6px rgba(0,0,0,.08);
            flex:1;
        }
        .btn{padding:6px 12px;border:none;border-radius:4px;cursor:pointer;}
        .btn-filter{background:#007bff;color:#fff;}
        .btn-export{background:#28a745;color:#fff;}
    </style>
</head>
<body>

<div class="navbar">
    <strong>Laporan</strong> |
    <a href="dashboard.php" style="color:#fff">Dashboard</a> |
    <a href="logout.php" style="color:#fff">Logout</a>
</div>

<div class="container">

    <h2>Laporan Penjualan</h2>

    <!-- ================= FILTER ================= -->
    <form method="GET" class="filter-box">
        <label>Dari:</label>
        <input type="date" name="start" value="<?= htmlspecialchars($start) ?>">
        <label>Sampai:</label>
        <input type="date" name="end" value="<?= htmlspecialchars($end) ?>">
        <button class="btn btn-filter" type="submit">Tampilkan</button>
    </form>

    <!-- ================= RINGKASAN ================= -->
    <div class="summary">
        <div class="card">
            <h4>Total Transaksi</h4>
            <p><?= $totalTransaksi ?></p>
        </div>
        <div class="card">
            <h4>Total Pendapatan</h4>
            <p>Rp <?= number_format($totalPendapatan,0,',','.') ?></p>
        </div>
    </div>

    <!-- ================= TABEL ================= -->
    <table>
        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Total</th>
        </tr>

        <?php if (!empty($reports)): ?>
            <?php foreach ($reports as $i => $r): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $r['id'] ?? '-' ?></td>
                <td><?= $r['date'] ?? '-' ?></td>
                <td>Rp <?= number_format($r['total'] ?? 0,0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Tidak ada data laporan</td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- ================= EXPORT ================= -->
    <br>
    <form action="reports_pdf.php" method="GET" target="_blank">
        <input type="hidden" name="start" value="<?= htmlspecialchars($start) ?>">
        <input type="hidden" name="end" value="<?= htmlspecialchars($end) ?>">
        <button class="btn btn-export" type="submit">
            Export ke PDF
        </button>
    </form>

</div>
</body>
</html>
