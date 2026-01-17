<?php
require_once __DIR__ . '/ApiService.php';

class PaymentService {

    /**
     * Ambil semua metode pembayaran
     */
    public static function getMethods($token = null) {
        return ApiService::request("/payments/methods", "GET", null, $token);
    }

    /**
     * Proses pembayaran transaksi
     * 
     * Contoh $data:
     * [
     *   "transaction_id" => 10,
     *   "method" => "cash",
     *   "paid_amount" => 50000
     * ]
     */
    public static function pay($data, $token = null) {
        return ApiService::request("/payments", "POST", $data, $token);
    }

    /**
     * Ambil detail pembayaran by ID
     */
    public static function getById($paymentId, $token = null) {
        return ApiService::request("/payments/" . $paymentId, "GET", null, $token);
    }

    /**
     * Ambil semua pembayaran
     */
    public static function getAll($token = null) {
        return ApiService::request("/payments", "GET", null, $token);
    }

    /**
     * Refund pembayaran (jika backend mendukung)
     */
    public static function refund($paymentId, $token = null) {
        return ApiService::request(
            "/payments/" . $paymentId . "/refund",
            "POST",
            null,
            $token
        );
    }
}
