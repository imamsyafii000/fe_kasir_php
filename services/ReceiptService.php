<?php
require_once __DIR__ . '/ApiService.php';

class ReceiptService {

    /**
     * Ambil struk transaksi (detail lengkap)
     */
    public static function getByTransactionId($transactionId, $token = null) {
        return ApiService::request(
            "/receipts/" . $transactionId,
            "GET",
            null,
            $token
        );
    }

    /**
     * Cetak struk versi HTML (untuk preview)
     */
    public static function printHtml($transactionId, $token = null) {
        return ApiService::request(
            "/receipts/" . $transactionId . "/html",
            "GET",
            null,
            $token
        );
    }

    /**
     * Cetak struk versi PDF (kalau backend support)
     */
    public static function printPdf($transactionId, $token = null) {
        return ApiService::request(
            "/receipts/" . $transactionId . "/pdf",
            "GET",
            null,
            $token
        );
    }

    /**
     * Kirim struk ke email customer (opsional)
     */
    public static function sendToEmail($transactionId, $email, $token = null) {
        return ApiService::request(
            "/receipts/" . $transactionId . "/send",
            "POST",
            ["email" => $email],
            $token
        );
    }
}
