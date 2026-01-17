<?php
session_start();
session_destroy();

// hapus semua data session
$_SESSION = [];

// redirect ke halaman login
header("Location: index.php");
exit;
