<?php
require_once "config/config.php";
require_once "includes/auth_check.php";
require_once "services/ApiService.php";
require_once "vendor/autoload.php";

use Dompdf\Dompdf;

// =====================
// AMBIL FILTER
// =====================
$start = $_GET["start"] ?? date("Y-m-01");
$end   = $_GET["end"]   ?? date("Y-m-d");

// =====================
// AMBIL DATA LAPORAN
// =====================
$reports = ApiService::request(
    "/reports?start=$start&end=$end",
    "GET",
    null,
    $_SESSION["token"]
);

// =====================
// HITUNG TOTAL
// =====================
$totalTransaksi  = 0;
$totalPendapatan = 0;

if (!empty($reports) && is_array($reports)) {
    foreach ($reports as $r) {
        $totalTransaksi++;
        $totalPendapatan += $r["total"];
    }
}

// =====================
// HTML UNTUK PDF
// =====================
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body{font-family:Arial;font-size:12px;}
        h2{text-align:center;}
        table{width:100%;border-collapse:collapse;margin-top:10px;}
        th,td{border:1px solid #000;padding:6px;text-align:center;}
        th{background:#eee;}
        .summary{margin-top:10px;}
    </style>
</head>
<body>

<h2>LAPORAN PENJUALAN</h2>
<p>Periode: '.$start.' s/d '.$end.'</p>

<div class="summary">
    <p><strong>Total Transaksi:</strong> '.$totalTransaksi.'</p>
    <p><strong>Total Pendapatan:</strong> Rp '.number_format($totalPendapatan,0,',','.').'</p>
</div>

<table>
    <tr>
        <th>No</th>
        <th>ID Transaksi</th>
        <th>Tanggal</th>
        <th>Total</th>
    </tr>';

if (!empty($reports) && is_array($reports)) {
    $no = 1;
    foreach ($reports as $r) {
        $html .= '
        <tr>
            <td>'.$no++.'</td>
            <td>'.$r["id"].'</td>
            <td>'.($r["date"] ?? "-").'</td>
            <td>Rp '.number_format($r["total"],0,',','.').'</td>
        </tr>';
    }
} else {
    $html .= '
    <tr>
        <td colspan="4">Tidak ada data</td>
    </tr>';
}

$html .= '
</table>

<p style="margin-top:20px;text-align:right;">
    Dicetak pada: '.date("Y-m-d H:i").'
</p>

</body>
</html>
';

// =====================
// GENERATE PDF
// =====================
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();

// tampilkan ke browser
$dompdf->stream("laporan_$start-$end.pdf", ["Attachment" => false]);
exit;
