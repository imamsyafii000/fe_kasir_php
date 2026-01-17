<?php
require_once "config/config.php";
require_once "services/ApiService.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["token"])) {
    header("Location: login.php");
    exit;
}

// =========================
// AMBIL TRANSAKSI UNPAID
// =========================
$response = ApiService::request(
    "/transactions/unpaid",   // ❗ endpoint sudah pakai /api di config
    "GET",
    null,
    $_SESSION["token"]
);

// kalau API balas error
if (isset($response["success"]) && $response["success"] === false) {
    die("API Error: " . ($response["message"] ?? "Gagal ambil transaksi"));
}

// pastikan array
$transactions = is_array($response) ? $response : [];

// =========================
// PROSES BAYAR VIA TRIPAY
// =========================
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["pay_tripay"])) {

    $payload = [
        "transaction_id" => $_POST["transaction_id"] ?? null,
        "amount"         => $_POST["total"] ?? 0,
        "method"         => $_POST["method"] ?? null,
        "customer_name"  => $_SESSION["user"]["name"]  ?? "Customer",
        "customer_email" => $_SESSION["user"]["email"] ?? "customer@email.com"
    ];

    $res = ApiService::request(
        "/payments/pay",   // ❗ sesuai paymentRoutes.js
        "POST",
        $payload,
        $_SESSION["token"]
    );

    if (isset($res["payment_url"])) {
        header("Location: " . $res["payment_url"]);
        exit;
    } else {
        $message = $res["message"] ?? "Gagal membuat pembayaran";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>💳 Pembayaran Tripay</h3>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Total</th>
                <th>Status</th>
                <th>Bayar</th>
            </tr>
        </thead>
        <tbody>

        <?php if (count($transactions) > 0): ?>
            <?php foreach ($transactions as $t): ?>

                <?php
                if (!is_array($t)) continue;

                $id     = $t["id"] ?? "-";
                $total  = $t["total"] ?? 0;
                $status = $t["status"] ?? "UNPAID";
                ?>

                <tr>
                    <td><?= htmlspecialchars($id) ?></td>
                    <td>Rp <?= number_format($total,0,',','.') ?></td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            <?= htmlspecialchars($status) ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" class="d-flex gap-2">
                            <input type="hidden" name="transaction_id" value="<?= $id ?>">
                            <input type="hidden" name="total" value="<?= $total ?>">

                            <select name="method" class="form-select form-select-sm" required>
                                <option value="">Metode</option>
                                <option value="BRIVA">BRI VA</option>
                                <option value="BCAVA">BCA VA</option>
                                <option value="MANDIRIVA">Mandiri VA</option>
                                <option value="QRIS">QRIS</option>
                            </select>

                            <button type="submit" name="pay_tripay" class="btn btn-success btn-sm">
                                Bayar
                            </button>
                        </form>
                    </td>
                </tr>

            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Tidak ada transaksi UNPAID
                </td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>
</div>

</body>
</html>
