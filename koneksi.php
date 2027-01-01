<?php
<<<<<<< HEAD
// koneksi.php - Menghubungkan PHP dengan database db_sawit
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "db_sawit";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . htmlspecialchars(mysqli_connect_error()));
}

=======
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect("localhost", "root", "", "db_sawit");
if (!$koneksi) {
    die("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
}
>>>>>>> 972f742b49272d432f92aa3db96367eaaec05136
mysqli_set_charset($koneksi, "utf8mb4");
