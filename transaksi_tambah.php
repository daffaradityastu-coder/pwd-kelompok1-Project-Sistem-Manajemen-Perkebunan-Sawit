<?php
require_once "koneksi.php";
require_once "auth.php";

$sql_komoditas = "SELECT id, kode_komoditas, nama_komoditasm, blok_asal, satuan, harga_satuan, stok
FROM komoditas WHERE stok > 0 ORDER BY nama_komoditas ASC";
$hasil_komoditas = mysqli_query($koneksi, $sql_komoditas);

$daftar_komoditas = array();
if ($hasil_komoditas) {
    while ($row = mysqli_fetch_assoc($hasil_komoditas)) {
        $daftar_komoditas[] = $row;
    }
    mysqli_free_result($hasil_komoditas);
}

$kode_otomatis = "TRX-" . time();
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi</title>
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <h1>SIM Sawit</h1>
            <span>Sistem Manajemen Panen & Distribusi TBS</span>
        </div>
        <nav>
            <ul class="menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="komoditas.php">Data Komoditas</a></li>
                <li><a href="transaksi_tambah.php" class="aktif">Input Transaksi</a></li>
                <li><a href="transaksi_riwayat.php">Riwayat Transaksi</a></li>
            </ul>
        </nav>
        <div class="user=panel">
            <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
            <form class="form-inline" action="logout.php" method="post">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>
    <main>
        <div class="kontainer-konten">
            <h2>Input Transaksi Penjualan / Pengiriman Hasil Sawit</h2>
            <p class="subjudul">Satu transaksi dapat memuat lebih dari satu komoditas.</p>
            <form id="form-transaksi" action="transaksi_proses.php" method="post">
                <fieldset>
                    <legend>Informasi Utama Transaksi</legend>
                    <div class="grid-form">
                        <div>
                            <label for="no_transaksi">Nomor Transaksi</label>
                            <input type="text" id="no_transaksi" name="no_transaksi" value="<?php echo $kode_otomatis; ?>" readonly>
                        </div>
                        <div>
                            <label for="tanggal">Tanggal Pengiriman</label>
                            <input type="date" id="tanggal" name="tanggal" required>
                        </div>
                        <div>
                            <label for="nama_mitra">Nama Mitra / Pembeli</label>
                            <input type="text" id="nama_mitra" name="nama_mitra" placeholder="Contoh: PT Sawit Menyawit" maxlength="100" required>
                        </div>
                        <div>
                            <label for="keteragan">Keterangan / No. Polisi Armada</label>
                            <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Truk Hino R 1234 AB" Maxlength="100" required>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    
                </fieldset>
            </form>
        </div>
    </main>
</body>
</html>