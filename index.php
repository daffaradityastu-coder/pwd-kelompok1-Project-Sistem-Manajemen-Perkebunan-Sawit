<?php
    require_once "koneksi.php";
    require_once "auth.php";

    $res_komoditas = mysqli_query($koneksi, "SELECT COUNT(*) AS total_komoditas, SUM(stok) AS total_stok FROM komoditas");
    $data_komoditas = mysqli_fetch_assoc($res_komoditas);
    mysqli_free_result($res_komoditas);

    $res_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS total_transaksi, SUM(total) AS total_pendapatan FROM transaksi");
    $data_transaksi = mysqli_fetch_assoc($res_transaksi);
?>