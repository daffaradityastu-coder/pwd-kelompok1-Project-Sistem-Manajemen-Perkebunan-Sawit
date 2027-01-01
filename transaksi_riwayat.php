<?php
require_once "auth.php";
require_once "koneksi.php";

$tgl_awal = isset($_GET["tgl_awal"]) ? trim($_GET["tgl_awal"]) : "";
$tgl_akhir = isset($_GET["tgl_akhir"]) ? trim($_GET["tgl_akhir"]) : "";

if ($tgl_awal !== "" && $tgl_akhir !== "") {
    $sql = "SELECT t.id, t.no_transaksi, t.tanggal, t.nama_mitra, t.total, u.nama_lengkap
            FROM transaksi t
            JOIN users u ON t.user_id = u.id
            WHERE t.tanggal >= ? AND t.tanggal <= ?
            ORDER BY t.tanggal DESC, t.id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $tgl_awal, $tgl_akhir);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT t.id, t.no_transaksi, t.tanggal, t.nama_mitra, t.total, u.nama_lengkap
            FROM transaksi t
            JOIN users u ON t.user_id = u.id
            ORDER BY t.tanggal DESC, t.id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi | SIM Perkebunan Sawit</title>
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
                <li><a href="transaksi_tambah.php">Input Transaksi</a></li>
                <li><a href="transaksi_riwayat.php" class="aktif">Riwayat Transaksi</a></li>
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
            <div class="header-bagian">
                <h2>Riwayat Transaksi Penjualan & Distribusi Sawit</h2>
                <a href="transaksi_tambah.php" class="btn-utama">+ Transaksi Baru</a>
            </div>

            <!-- Filter Laporan Berdasarkan Tanggal -->
            <form action="transaksi_riwayat.php" method="get" class="form-filter-tanggal">
                <div>
                    <label for="tgl_awal">Dari Tanggal</label>
                    <input type="date" id="tgl_awal" name="tgl_awal" value="<?php echo htmlspecialchars($tgl_awal); ?>">
                </div>
                <div>
                    <label for="tgl_akhir">Sampai Tanggal</label>
                    <input type="date" id="tgl_akhir" name="tgl_akhir" value="<?php echo htmlspecialchars($tgl_akhir); ?>">
                </div>
                <div class="tombol-filter">
                    <button type="submit" class="btn-sekunder">Filter Laporan</button>
                    <?php if ($tgl_awal !== "" || $tgl_akhir !== "") { ?>
                        <a href="transaksi_riwayat.php" class="btn-reset-link">Reset</a>
                    <?php } ?>
                </div>
            </form>

            <?php if ($hasil && mysqli_num_rows($hasil) > 0) { ?>
                <div class="tabel-responsif">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Mitra Pabrik / Pembeli</th>
                                <th>Petugas Pencatat</th>
                                <th>Total Transaksi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; $grand_total = 0; while ($row = mysqli_fetch_assoc($hasil)) {
                                $grand_total = $grand_total + (int) $row["total"];
                            ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($row["no_transaksi"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row["tanggal"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["nama_mitra"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["nama_lengkap"]); ?></td>
                                    <td class="format-rupiah"><?php echo (int) $row["total"]; ?></td>
                                    <td>
                                        <a href="transaksi_detail.php?id=<?php echo (int) $row["id"]; ?>" class="btn-kecil">Lihat Detail</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Total Akumulasi Periode Tampil</th>
                                <th colspan="2" class="format-rupiah"><?php echo $grand_total; ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php mysqli_free_result($hasil); ?>
            <?php } else { ?>
                <p>Tidak ditemukan riwayat transaksi pada periode tersebut.</p>
            <?php } ?>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Informasi Manajemen Perkebunan Sawit - Program Studi D3 Teknik Informatika</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);
?>
