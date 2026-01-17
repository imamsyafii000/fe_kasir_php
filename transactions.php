<?php
require_once "config/config.php";
require_once "includes/auth_check.php";
require_once "services/ApiService.php";

$products = ApiService::request("/products", "GET", null, $_SESSION["token"]);
if (isset($products["data"])) $products = $products["data"];

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["checkout"])) {

    $items = [];
    $total = 0;

    foreach ($_POST["product_id"] as $i => $pid) {
        $qty   = (int) ($_POST["qty"][$i] ?? 0);
        $price = (int) ($_POST["price"][$i] ?? 0);

        if ($qty > 0) {
            $items[] = [
                "product_id" => $pid,
                "qty"        => $qty,
                "price"      => $price
            ];
            $total += $qty * $price;
        }
    }

    if ($items) {
        $payload = [
            "items" => $items,
            "total" => $total,
            "payment_method" => "cash"
        ];

        $res = ApiService::request("/transactions", "POST", $payload, $_SESSION["token"]);
        $message = $res["message"] ?? "Transaksi berhasil";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Transaksi</title>
<script src="https://unpkg.com/html5-qrcode"></script>
<style>
body{font-family:Arial;background:#f4f6f9;}
table{width:100%;border-collapse:collapse;background:#fff;}
th,td{padding:8px;border:1px solid #ddd;text-align:center;}
.search-box{margin-bottom:10px;display:flex;gap:10px;}
.btn{padding:6px 12px;border:none;border-radius:4px;cursor:pointer;}
.btn-scan{background:#17a2b8;color:#fff;}
</style>
</head>
<body>

<h2>Transaksi</h2>

<?php if($message): ?>
<div style="background:#e9ffe9;padding:10px"><?= $message ?></div>
<?php endif; ?>

<div class="search-box">
    <input type="text" id="searchInput" placeholder="Cari produk...">
    <input type="text" id="scanInput" placeholder="Scan / input kode..." onkeypress="scanEnter(event)">
    <button type="button" class="btn btn-scan" onclick="openScanner()">📷 Scan Kamera</button>
</div>

<div id="scannerBox" style="display:none;margin-bottom:15px;">
    <div id="reader" style="width:300px;"></div>
    <button onclick="closeScanner()">Tutup Kamera</button>
</div>

<form method="POST">

<table id="productTable">
<tr>
    <th>Pilih</th>
    <th>Kode</th>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>

<?php foreach ($products as $p): ?>
<tr data-name="<?= strtolower($p["name"]) ?>" data-code="<?= $p["code"] ?>">
    <td><input type="checkbox" onclick="toggleRow(this)"></td>
    <td><?= $p["code"] ?></td>
    <td><?= $p["name"] ?></td>
    <td>Rp <?= number_format($p["price"],0,',','.') ?></td>
    <td><input type="number" name="qty[]" value="0" min="0" onchange="calcTotal()"></td>
    <td class="subtotal">0</td>

    <input type="hidden" name="product_id[]" value="<?= $p["id"] ?>">
    <input type="hidden" name="price[]" value="<?= $p["price"] ?>">
</tr>
<?php endforeach; ?>
</table>

<h3>Total: Rp <span id="total">0</span></h3>

<button type="submit" name="checkout">Checkout</button>

</form>

<script>
// ================= SEARCH =================
document.getElementById("searchInput").addEventListener("keyup", function(){
    const key = this.value.toLowerCase();
    document.querySelectorAll("#productTable tr").forEach((row,i)=>{
        if(i===0) return;
        row.style.display = row.dataset.name.includes(key) ? "" : "none";
    });
});

// ================= SCAN MANUAL =================
function scanEnter(e){
    if(e.key==="Enter"){
        e.preventDefault();
        addByCode(e.target.value);
        e.target.value="";
    }
}

// ================= SCAN KAMERA =================
let html5Qr;

function openScanner(){
    document.getElementById("scannerBox").style.display="block";
    html5Qr = new Html5Qrcode("reader");

    html5Qr.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 200 },
        code => {
            addByCode(code);
            closeScanner();
        }
    );
}

function closeScanner(){
    document.getElementById("scannerBox").style.display="none";
    if(html5Qr){
        html5Qr.stop().then(()=>{});
    }
}

// ================= ADD BY CODE =================
function addByCode(code){
    let found = false;
    document.querySelectorAll("#productTable tr").forEach((row,i)=>{
        if(i===0) return;

        if(row.dataset.code === code){
            const cb = row.querySelector("input[type=checkbox]");
            const qty = row.querySelector("input[type=number]");
            cb.checked = true;
            qty.value = parseInt(qty.value || 0) + 1;
            found = true;
        }
    });

    if(!found) alert("Produk dengan kode "+code+" tidak ditemukan");
    calcTotal();
}

// ================= TOTAL =================
function toggleRow(cb){
    const qty = cb.closest("tr").querySelector("input[type=number]");
    qty.value = cb.checked ? 1 : 0;
    calcTotal();
}

function calcTotal(){
    let total = 0;
    document.querySelectorAll("#productTable tr").forEach((row,i)=>{
        if(i===0) return;

        const qty = parseInt(row.querySelector("input[type=number]").value) || 0;
        const price = parseInt(row.querySelector("input[name='price[]']").value) || 0;
        const sub = qty * price;
        row.querySelector(".subtotal").innerText = sub.toLocaleString();
        total += sub;
    });
    document.getElementById("total").innerText = total.toLocaleString();
}
</script>

</body>
</html>
