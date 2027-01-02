<?php
require_once "auth.php";
require_once "koneksi.php";

$sql_komoditas = "SELECT id, kode_komoditas, nama_komoditas, blok_asal, satuan, harga_satuan, stok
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
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi Panen | SIM Perkebunan Sawit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <h1>SIM Perkebunan Sawit</h1>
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
        <div class="user-panel">
            <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
            <form class="form-inline" action="logout.php" method="post">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <main>
        <section class="kontainer-konten">
            <h2>Input Transaksi Penjualan / Pengiriman Hasil Sawit</h2>
            <p class="subjudul">Satu transaksi dapat memuat lebih dari satu komoditas / blok panen sawit.</p>

            <form id="form-transaksi" action="transaksi_proses.php" method="post">
                <fieldset>
                    <legend>Informasi Utama Transaksi</legend>
                    <div class="grid-form">
                        <div>
                            <label for="no_transaksi">Nomor Transaksi</label>
                            <input type="text" id="no_transaksi" name="no_transaksi" value="<?php echo htmlspecialchars($kode_otomatis); ?>" readonly>
                        </div>
                        <div>
                            <label for="tanggal">Tanggal Pengiriman</label>
                            <input type="date" id="tanggal" name="tanggal" required>
                        </div>
                        <div>
                            <label for="nama_mitra">Nama Mitra Pabrik (PKS) / Pembeli</label>
                            <input type="text" id="nama_mitra" name="nama_mitra" placeholder="Contoh: PT Sawit Sejahtera Mill" maxlength="100" required>
                        </div>
                        <div>
                            <label for="keterangan">Keterangan / No. Polisi Armada</label>
                            <input type="text" id="keterangan" name="keterangan" placeholder="Contoh: Truk R 8821 AB - Supir Pak Wawan">
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Rincian Item Komoditas Sawit</legend>
                    <div class="tabel-responsif">
                        <table id="tabel-item-transaksi">
                            <thead>
                                <tr>
                                    <th>Komoditas & Blok Kebun</th>
                                    <th>Harga Satuan (Rp)</th>
                                    <th>Stok Tersedia</th>
                                    <th>Jumlah Kirim</th>
                                    <th>Subtotal (Rp)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="body-item-transaksi">
                                <tr class="baris-item">
                                    <td>
                                        <select name="komoditas_id[]" class="pilih-komoditas" required>
                                            <option value="" data-harga="0" data-stok="0">-- Pilih Komoditas Sawit --</option>
                                            <?php foreach ($daftar_komoditas as $kmd) { ?>
                                                <option value="<?php echo (int) $kmd["id"]; ?>"
                                                        data-harga="<?php echo (int) $kmd["harga_satuan"]; ?>"
                                                        data-stok="<?php echo (int) $kmd["stok"]; ?>">
                                                    <?php echo htmlspecialchars($kmd["kode_komoditas"] . " - " . $kmd["nama_komoditas"] . " (" . $kmd["blok_asal"] . ")"); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="tampil-harga" value="0" readonly>
                                    </td>
                                    <td>
                                        <input type="text" class="tampil-stok" value="0" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="jumlah[]" class="input-jumlah" min="1" value="1" required>
                                    </td>
                                    <td>
                                        <input type="text" class="tampil-subtotal" value="0" readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-hapus btn-hapus-baris">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="aksi-bawah-tabel">
                        <button type="button" id="btn-tambah-baris" class="btn-sekunder">+ Tambah Baris Item</button>
                        <div class="kotak-total">
                            <span>Total Keseluruhan Transaksi:</span>
                            <strong id="tampil-total-keseluruhan">Rp 0</strong>
                        </div>
                    </div>
                </fieldset>

                <div class="grup-tombol">
                    <button type="submit" class="btn-utama">Simpan Transaksi</button>
                    <a href="transaksi_riwayat.php" class="btn-sekunder">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Informasi Manajemen Perkebunan Sawit - Program Studi D3 Teknik Informatika</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
