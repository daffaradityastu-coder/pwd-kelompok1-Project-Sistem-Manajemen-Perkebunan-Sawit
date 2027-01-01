<?php
// buat_user.php - Utilitas membuat akun baru dengan password_hash()
require_once "koneksi.php";

$username = "petugas_kebun";
$password = "sawit123";
$nama_lengkap = "Ahmad Fauzi";
$jabatan = "Petugas Gudang & Timbang";

$sql = "SELECT id FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$sudah_ada = mysqli_num_rows($hasil) > 0;
mysqli_stmt_close($stmt);

if ($sudah_ada) {
    $pesan = "Username sudah terdaftar.";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql_insert = "INSERT INTO users (username, password, nama_lengkap, jabatan) VALUES (?, ?, ?, ?)";
    $stmt_insert = mysqli_prepare($koneksi, $sql_insert);
    mysqli_stmt_bind_param($stmt_insert, "ssss", $username, $hash, $nama_lengkap, $jabatan);

    if (mysqli_stmt_execute($stmt_insert)) {
        $pesan = "Akun petugas_kebun (password: sawit123) berhasil dibuat. Segera hapus file buat_user.php.";
    } else {
        $pesan = "Gagal membuat akun: " . mysqli_stmt_error($stmt_insert);
    }
    mysqli_stmt_close($stmt_insert);
}

mysqli_close($koneksi);
echo htmlspecialchars($pesan);
