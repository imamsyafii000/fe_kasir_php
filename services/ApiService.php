<?php
require_once __DIR__ . '/../config/config.php';

class ApiService {

    /**
     * Kirim request ke backend API
     * 
     * @param string $endpoint contoh: "/products"
     * @param string $method   GET | POST | PUT | DELETE
     * @param array|null $data data body (untuk POST/PUT)
     * @param string|null $token JWT token (opsional)
     * @return array|null
     */
    public static function request($endpoint, $method = "GET", $data = null, $token = null) {

        $url = rtrim(API_BASE_URL, "/") . $endpoint;
        $ch  = curl_init($url);

        // =====================
        // HEADER
        // =====================
        $headers = [
            "Content-Type: application/json",
            "Accept: application/json"
        ];

        if ($token) {
            $headers[] = "Authorization: Bearer " . $token;
        }

        // =====================
        // SET CURL OPTIONS
        // =====================
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        // =====================
        // BODY (POST / PUT)
        // =====================
        if (in_array(strtoupper($method), ["POST", "PUT", "PATCH"]) && $data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        // =====================
        // EXECUTE
        // =====================
        $response = curl_exec($ch);

        // =====================
        // ERROR HANDLING
        // =====================
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            return [
                "success" => false,
                "message" => "CURL Error: " . $error
            ];
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // =====================
        // PARSE JSON
        // =====================
        $result = json_decode($response, true);

        // kalau response bukan JSON
        if ($result === null && json_last_error() !== JSON_ERROR_NONE) {
            return [
                "success" => false,
                "message" => "Response bukan JSON",
                "raw"     => $response
            ];
        }

        // =====================
        // HANDLE STATUS CODE
        // =====================
        if ($httpCode >= 200 && $httpCode < 300) {
            return $result;
        } else {
            return [
                "success" => false,
                "status"  => $httpCode,
                "message" => $result["message"] ?? "Request gagal",
                "data"    => $result
            ];
        }
    }
}
