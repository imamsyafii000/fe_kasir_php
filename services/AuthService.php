<?php
require_once __DIR__ . '/ApiService.php';

class AuthService {

    /**
     * Login user
     * @param string $email
     * @param string $password
     * @return array
     */
    public static function login($email, $password) {
        return ApiService::request("/auth/login", "POST", [
            "email"    => $email,
            "password" => $password
        ]);
    }

    /**
     * Logout user (opsional jika backend punya endpoint logout)
     */
    public static function logout() {
        return ApiService::request("/auth/logout", "POST", null, $_SESSION["token"] ?? null);
    }

    /**
     * Ambil data user dari token (profile)
     */
    public static function me() {
        return ApiService::request("/auth/me", "GET", null, $_SESSION["token"] ?? null);
    }

    /**
     * Register user (kalau backend mendukung)
     */
    public static function register($name, $email, $password) {
        return ApiService::request("/auth/register", "POST", [
            "name"     => $name,
            "email"    => $email,
            "password" => $password
        ]);
    }
}
