<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// redirect kalau belum login
if (!isset($_SESSION["token"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Kasir App</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="transactions.php">Transactions</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="payments.php">Payments</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="receipts.php">Receipts</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="reports.php">Reports</a>
                </li>

            </ul>

            <!-- USER INFO -->
            <div class="d-flex align-items-center text-white">
                <span class="me-3">
                    👤 <?= $_SESSION["user"]["name"] ?? "User" ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- MAIN CONTAINER -->
<div class="container mt-4">
