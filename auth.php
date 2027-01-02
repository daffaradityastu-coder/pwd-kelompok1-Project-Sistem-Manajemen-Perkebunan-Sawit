<?php
// auth.php - Penjaga halaman agar hanya dapat diakses setelah login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?status=harus_login");
    exit;
}
