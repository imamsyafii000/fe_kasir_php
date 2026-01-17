<?php
require_once "config/config.php";
require_once "services/AuthService.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($email && $password) {

        $result = AuthService::login($email, $password);

        if (isset($result["token"])) {

            $_SESSION["token"] = $result["token"];
            $_SESSION["user"]  = $result["user"] ?? [];

            header("Location: dashboard.php");
            exit;

        } else {
            $error = $result["message"] ?? "Login gagal!";
        }

    } else {
        $error = "Email dan password wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Aplikasi Kasir</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .login-box{
            background:#fff;
            padding:30px;
            width:350px;
            border-radius:8px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }
        h2{text-align:center;margin-bottom:20px;}
        input{
            width:100%;
            padding:10px;
            margin:8px 0;
            border:1px solid #ccc;
            border-radius:4px;
        }
        button{
            width:100%;
            padding:10px;
            background:#007bff;
            color:#fff;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }
        button:hover{background:#0056b3;}
        .error{
            background:#ffe1e1;
            color:#b00000;
            padding:8px;
            margin-bottom:10px;
            border-radius:4px;
            text-align:center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Kasir</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Masuk</button>
    </form>
</div>

</body>
</html>
