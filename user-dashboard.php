<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    echo "<script>alert('Access Denied!'); window.location.href='login.php';</script>";
    exit();
}

// Admin dashboard content...
?>
