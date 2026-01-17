<?php
require_once __DIR__ . '/ApiService.php';

class ProductService {

    /**
     * Ambil semua produk
     */
    public static function getAll($token = null) {
        return ApiService::request("/products", "GET", null, $token);
    }

    /**
     * Ambil detail produk by ID
     */
    public static function getById($id, $token = null) {
        return ApiService::request("/products/" . $id, "GET", null, $token);
    }

    /**
     * Tambah produk baru
     */
    public static function create($data, $token = null) {
        // $data = ["nama"=>..., "harga"=>..., "stok"=>...]
        return ApiService::request("/products", "POST", $data, $token);
    }

    /**
     * Update produk
     */
    public static function update($id, $data, $token = null) {
        return ApiService::request("/products/" . $id, "PUT", $data, $token);
    }

    /**
     * Hapus produk
     */
    public static function delete($id, $token = null) {
        return ApiService::request("/products/" . $id, "DELETE", null, $token);
    }

    /**
     * Update stok produk
     */
    public static function updateStock($id, $stok, $token = null) {
        return ApiService::request(
            "/products/" . $id . "/stock",
            "PUT",
            ["stok" => $stok],
            $token
        );
    }
}
