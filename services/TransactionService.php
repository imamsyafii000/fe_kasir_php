<?php
require_once __DIR__ . '/ApiService.php';

class TransactionService {

    /**
     * Ambil semua transaksi
     */
    public static function getAll($token = null) {
        return ApiService::request("/transactions", "GET", null, $token);
    }

    /**
     * Ambil detail transaksi by ID
     */
    public static function getById($id, $token = null) {
        return ApiService::request("/transactions/" . $id, "GET", null, $token);
    }

    /**
     * Buat transaksi baru
     * 
     * Contoh $data:
     * [
     *   "items" => [
     *      ["product_id"=>1,"qty"=>2],
     *      ["product_id"=>3,"qty"=>1]
     *   ],
     *   "payment_method" => "cash",
     *   "paid_amount" => 50000
     * ]
     */
    public static function create($data, $token = null) {
        return ApiService::request("/transactions", "POST", $data, $token);
    }

    /**
     * Update transaksi (jika backend mendukung)
     */
    public static function update($id, $data, $token = null) {
        return ApiService::request("/transactions/" . $id, "PUT", $data, $token);
    }

    /**
     * Hapus transaksi
     */
    public static function delete($id, $token = null) {
        return ApiService::request("/transactions/" . $id, "DELETE", null, $token);
    }

    /**
     * Ambil transaksi berdasarkan tanggal
     */
    public static function getByDate($start, $end, $token = null) {
        return ApiService::request(
            "/transactions?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }

    /**
     * Ambil item transaksi
     */
    public static function getItems($transactionId, $token = null) {
        return ApiService::request(
            "/transactions/" . $transactionId . "/items",
            "GET",
            null,
            $token
        );
    }

    /**
     * Cetak struk transaksi
     */
    public static function getReceipt($transactionId, $token = null) {
        return ApiService::request(
            "/transactions/" . $transactionId . "/receipt",
            "GET",
            null,
            $token
        );
    }
}
