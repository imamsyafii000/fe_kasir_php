<?php
require_once "config/config.php";
require_once "includes/auth_check.php";
require_once "services/ApiService.php";

// =====================
// AMBIL LIST TRANSAKSI SUDAH DIBAYAR
// =====================
$receipts = ApiService::request("/receipts", "GET", null, $_SESSION["token"]);

// =====================
// AMBIL DETAIL STRUK
// =====================
$detail = null;

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $detail = ApiService::request("/receipts/$id", "GET", null, $_SESSION["token"]);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk | Aplikasi Kasir</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .navbar{background:#007bff;color:#fff;padding:15px;}
        .container{padding:20px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th,td{padding:10px;border:1px solid #ddd;text-align:center;}
        th{background:#f1f1f1;}
        .btn{padding:6px 12px;border:none;border-radius:4px;cursor:pointer;}
        .btn-print{background:#28a745;color:#fff;}
        .receipt-box{
            margin-top:20px;
            background:#fff;
            padding:20px;
            width:300px;
            border:1px dashed #333;
        }
        .receipt-box h3{text-align:center;margin:0 0 10px;}
        .receipt-box p{margin:4px 0;font-size:14px;}
        .receipt-box table{width:100%;font-size:13px;}
        .receipt-box td{border:none;padding:3px;}
        .text-center{text-align:center;}
    </style>
</head>
<body>

<div class="navbar">
    <strong>Struk</strong> |
    <a href="dashboard.php" style="color:#fff">Dashboard</a> |
    <a href="payments.php" style="color:#fff">Pembayaran</a> |
    <a href="logout.php" style="color:#fff">Logout</a>
</div>

<div class="container">

    <h2>Daftar Struk</h2>

    <!-- ================= LIST STRUK ================= -->
    <table>
        <tr>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>

        <?php if (!empty($receipts) && is_array($receipts)): ?>
            <?php foreach ($receipts as $r): ?>
            <tr>
                <td><?= $r["transaction_id"] ?? $r["id"] ?></td>
                <td><?= $r["date"] ?? "-" ?></td>
                <td>Rp <?= number_format($r["total"],0,',','.') ?></td>
                <td>
                    <a class="btn btn-print" href="receipts.php?id=<?= $r["transaction_id"] ?? $r["id"] ?>">
                        Lihat / Cetak
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada struk</td></tr>
        <?php endif; ?>
    </table>

    <!-- ================= DETAIL STRUK ================= -->
    <?php if ($detail): ?>
        <div class="receipt-box" id="printArea">
            <h3>TOKO MAJU JAYA</h3>
            <p class="text-center">Jl. Contoh No.123</p>
            <hr>

            <p>ID Transaksi: <?= $detail["id"] ?></p>
            <p>Tanggal: <?= $detail["date"] ?? date("Y-m-d H:i") ?></p>
            <hr>

            <table>
                <?php foreach ($detail["items"] as $it): ?>
                <tr>
                    <td><?= $it["name"] ?></td>
                    <td><?= $it["qty"] ?> x <?= number_format($it["price"],0,',','.') ?></td>
                    <td align="right">
                        <?= number_format($it["qty"] * $it["price"],0,',','.') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

            <hr>
            <p>Total : Rp <?= number_format($detail["total"],0,',','.') ?></p>
            <p>Bayar : Rp <?= number_format($detail["paid"],0,',','.') ?></p>
            <p>Kembali: Rp <?= number_format($detail["change"],0,',','.') ?></p>

            <p class="text-center">Terima kasih 🙏</p>

            <button class="btn btn-print" onclick="printReceipt()">
                Cetak Struk
            </button>
        </div>
    <?php endif; ?>

</div>

<script>
function printReceipt(){
    const printContent = document.getElementById("printArea").innerHTML;
    const win = window.open("", "", "width=400,height=600");
    win.document.write(`
        <html>
        <head>
            <title>Struk</title>
            <style>
                body{font-family:Courier New;font-size:12px;}
                hr{border:1px dashed #000;}
                table{width:100%;}
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `);
    win.document.close();
    win.print();
}
</script>

</body>
</html>
