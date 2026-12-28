<?php
require_once "koneksi.php";
require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    mysqli_close($koneksi);
    header("Location: transaksi_tambah.php");
    exit;
}