<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    mysqli_close($koneksi);
    header("Location: komoditas.php");
    exit;
}

$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";

if ($id === "" || !ctype_digit($id)) {
    mysqli_close($koneksi);
    header("Location: komoditas.php?status=id_tidak_valid");
    exit;
}

$id_angka = (int) $id;

// Cek apakah komoditas pernah dipakai pada detail_transaksi agar tidak melanggar Foreign Key
$sql_cek = "SELECT id FROM detail_transaksi WHERE komoditas_id = ? LIMIT 1";
$stmt_cek = mysqli_prepare($koneksi, $sql_cek);
mysqli_stmt_bind_param($stmt_cek, "i", $id_angka);
mysqli_stmt_execute($stmt_cek);
$hasil_cek = mysqli_stmt_get_result($stmt_cek);
$terpakai = mysqli_num_rows($hasil_cek) > 0;
mysqli_stmt_close($stmt_cek);

if ($terpakai) {
    mysqli_close($koneksi);
    header("Location: komoditas.php?status=gagal_relasi");
    exit;
}

$sql_hapus = "DELETE FROM komoditas WHERE id = ?";
$stmt_hapus = mysqli_prepare($koneksi, $sql_hapus);

if ($stmt_hapus) {
    mysqli_stmt_bind_param($stmt_hapus, "i", $id_angka);
    mysqli_stmt_execute($stmt_hapus);
    $terhapus = mysqli_stmt_affected_rows($stmt_hapus) > 0;
    mysqli_stmt_close($stmt_hapus);
    mysqli_close($koneksi);

    if ($terhapus) {
        header("Location: komoditas.php?status=hapus_sukses");
    } else {
        header("Location: komoditas.php?status=id_tidak_valid");
    }
    exit;
}

mysqli_close($koneksi);
header("Location: komoditas.php");
exit;
