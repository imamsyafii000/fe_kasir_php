<?php
require_once "config/config.php";
require_once "includes/auth_check.php";
require_once "services/ApiService.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================
// CEK TOKEN
// =====================
if (!isset($_SESSION["token"])) {
    header("Location: index.php");
    exit;
}

// =====================
// HANDLE FORM SUBMIT
// =====================
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // TAMBAH PRODUK
    if (isset($_POST["action"]) && $_POST["action"] === "add") {
        $data = [
            "code"     => trim($_POST["code"]),
            "name"     => trim($_POST["name"]),
            "price"    => (int) $_POST["price"],
            "stock"    => (int) $_POST["stock"],
            "category" => $_POST["category"] ?? null
        ];

        $res = ApiService::request("/products", "POST", $data, $_SESSION["token"]);
        $message = $res["message"] ?? "Produk berhasil ditambahkan";
    }

    // UPDATE PRODUK
    if (isset($_POST["action"]) && $_POST["action"] === "update") {
        $id = $_POST["id"];

        $data = [
            "code"     => trim($_POST["code"]),
            "name"     => trim($_POST["name"]),
            "price"    => (int) $_POST["price"],
            "stock"    => (int) $_POST["stock"],
            "category" => $_POST["category"] ?? null
        ];

        $res = ApiService::request("/products/$id", "PUT", $data, $_SESSION["token"]);
        $message = $res["message"] ?? "Produk berhasil diupdate";
    }

    // HAPUS PRODUK
    if (isset($_POST["action"]) && $_POST["action"] === "delete") {
        $id = $_POST["id"];

        $res = ApiService::request("/products/$id", "DELETE", null, $_SESSION["token"]);
        $message = $res["message"] ?? "Produk berhasil dihapus";
    }
}

// =====================
// AMBIL DATA PRODUK
// =====================
$products = ApiService::request("/products", "GET", null, $_SESSION["token"]);

// kalau backend balikin {data: [...]}
if (isset($products["data"])) {
    $products = $products["data"];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk | Aplikasi Kasir</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .navbar{background:#007bff;color:#fff;padding:15px;}
        .container{padding:20px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th,td{padding:10px;border:1px solid #ddd;text-align:left;}
        th{background:#f1f1f1;}
        .btn{padding:6px 12px;border:none;border-radius:4px;cursor:pointer;}
        .btn-add{background:#28a745;color:#fff;}
        .btn-delete{background:#dc3545;color:#fff;}
        .alert{background:#e9ffe9;padding:10px;margin-bottom:15px;border:1px solid #b6f2b6;}
        form.inline{display:inline;}
        input{padding:6px;margin:3px;}
    </style>
</head>
<body>

<div class="navbar">
    <strong>Produk</strong> |
    <a href="dashboard.php" style="color:#fff">Dashboard</a> |
    <a href="logout.php" style="color:#fff">Logout</a>
</div>

<div class="container">

    <h2>Manajemen Produk</h2>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- FORM TAMBAH -->
    <h3>Tambah Produk</h3>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="text" name="code" placeholder="Kode Produk" required>
        <input type="text" name="name" placeholder="Nama Produk" required>
        <input type="number" name="price" placeholder="Harga" required>
        <input type="number" name="stock" placeholder="Stok" required>
        <input type="text" name="category" placeholder="Kategori (opsional)">
        <button class="btn btn-add" type="submit">Tambah</button>
    </form>

    <hr>

    <!-- TABEL PRODUK -->
    <h3>Daftar Produk</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php if (!empty($products) && is_array($products)): ?>
            <?php $no = 1; ?>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($p["code"] ?? "-") ?></td>
                <td><?= htmlspecialchars($p["name"] ?? "-") ?></td>
                <td>Rp <?= number_format((int)($p["price"] ?? 0),0,',','.') ?></td>
                <td><?= (int)($p["stock"] ?? 0) ?></td>
                <td><?= htmlspecialchars($p["category"] ?? "-") ?></td>
                <td>

                    <!-- DELETE -->
                    <form method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $p["id"] ?>">
                        <button class="btn btn-delete" type="submit">Hapus</button>
                    </form>

                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">Data produk kosong</td></tr>
        <?php endif; ?>

    </table>

</div>

</body>
</html>
