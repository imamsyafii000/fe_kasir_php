<?php
require_once "config/config.php";
require_once "includes/auth_check.php";
require_once "services/ApiService.php";

// ==================
// AMBIL DATA PRODUK
// ==================
$products = ApiService::request("/products", "GET", null, $_SESSION["token"]);
if (isset($products["data"])) {
    $products = $products["data"];
}
$totalProduk = is_array($products) ? count($products) : 0;

// ==================
// AMBIL DATA TRANSAKSI
// ==================
$transactions = ApiService::request("/transactions", "GET", null, $_SESSION["token"]);
if (isset($transactions["data"])) {
    $transactions = $transactions["data"];
}
$totalTransaksi = is_array($transactions) ? count($transactions) : 0;

// ==================
// HITUNG PENDAPATAN
// ==================
$totalPendapatan = 0;
if (is_array($transactions)) {
    foreach ($transactions as $t) {
        $totalPendapatan += (int)($t["total"] ?? 0);
    }
}

$userName = $_SESSION["user"]["name"] ?? "User";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Aplikasi Kasir</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
        }
        .navbar{
            background:#007bff;
            color:#fff;
            padding:15px 20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .container{
            padding:20px;
        }
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
            gap:20px;
        }
        .card{
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,.1);
        }
        .card h3{
            margin:0;
            font-size:16px;
            color:#555;
        }
        .card p{
            font-size:26px;
            margin:10px 0 0;
            font-weight:bold;
        }
        .menu{
            margin-top:30px;
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(150px,1fr));
            gap:15px;
        }
        .menu a{
            display:block;
            padding:15px;
            background:#fff;
            text-align:center;
            text-decoration:none;
            color:#333;
            border-radius:6px;
            box-shadow:0 2px 6px rgba(0,0,0,.08);
        }
        .menu a:hover{
            background:#e9f1ff;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>Aplikasi Kasir</strong></div>
    <div>
        Halo, <?= htmlspecialchars($userName) ?> |
        <a href="logout.php" style="color:#fff;text-decoration:underline;">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Dashboard</h2>

    <!-- Ringkasan -->
    <div class="cards">
        <div class="card">
            <h3>Total Produk</h3>
            <p><?= $totalProduk ?></p>
        </div>
        <div class="card">
            <h3>Total Transaksi</h3>
            <p><?= $totalTransaksi ?></p>
        </div>
        <div class="card">
            <h3>Total Pendapatan</h3>
            <p>Rp <?= number_format($totalPendapatan,0,',','.') ?></p>
        </div>
    </div>

    <!-- Menu -->
    <div class="menu">
        <a href="products.php">📦 Produk</a>
        <a href="transactions.php">🧾 Transaksi</a>
        <a href="payments.php">💳 Pembayaran</a>
        <a href="reports.php">📊 Laporan</a>
        <a href="receipts.php">🖨️ Struk</a>
    </div>

</div>

</body>
</html>
