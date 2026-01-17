<?php
if (!isset($_SESSION["token"])) {
    header("Location: index.php");
    exit;
}
