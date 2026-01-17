<?php
require_once __DIR__ . '/ApiService.php';

class ReportService {

    /**
     * Ambil laporan penjualan (by tanggal)
     */
    public static function getSalesReport($start, $end, $token = null) {
        return ApiService::request(
            "/reports?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }

    /**
     * Ambil ringkasan laporan (dashboard)
     */
    public static function getSummary($token = null) {
        return ApiService::request(
            "/reports/summary",
            "GET",
            null,
            $token
        );
    }

    /**
     * Ambil laporan per produk
     */
    public static function getProductReport($start, $end, $token = null) {
        return ApiService::request(
            "/reports/products?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }

    /**
     * Ambil laporan per metode pembayaran
     */
    public static function getPaymentReport($start, $end, $token = null) {
        return ApiService::request(
            "/reports/payments?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }

    /**
     * Ambil laporan per kasir / user
     */
    public static function getCashierReport($start, $end, $token = null) {
        return ApiService::request(
            "/reports/cashiers?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }

    /**
     * Export laporan ke PDF (jika backend menyediakan)
     */
    public static function exportPdf($start, $end, $token = null) {
        return ApiService::request(
            "/reports/export/pdf?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }

    /**
     * Export laporan ke Excel (opsional)
     */
    public static function exportExcel($start, $end, $token = null) {
        return ApiService::request(
            "/reports/export/excel?start=$start&end=$end",
            "GET",
            null,
            $token
        );
    }
}
