<?php
    require_once "koneksi.php";
    require_once "auth.php";

    $res_komoditas = mysqli_query($koneksi, "SELECT COUNT(*) AS total_komoditas, SUM(stok)
    AS total_stok FROM komoditas");
    $data_komoditas = mysqli_fetch_assoc($res_komoditas);
    mysqli_free_result($res_komoditas);

    $res_transaksi = mysqli_query($koneksi, "SELECT COUNT(*) AS total_transaksi, SUM(total)
    AS total_pendapatan FROM transaksi");
    $data_transaksi = mysqli_fetch_assoc($res_transaksi);
    mysqli_free_result($res_transaksi);

    $sql_terbaru = "SELECT t.id, t.no_transaksi, t.tanggal, t.nama_mitra, t.total, u.nama_lengkap
    FROM transaksi t JOIN users u ON t.user_id = u.id ORDER BY t.id DESC LIMIT 5";
    $hasil_terbaru = mysqli_query($koneksi, $sql_terbaru);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <h1>SIM Sawit</h1>
            <span>Sistem Manajemen Panen & Distribusi TBS</span>
        </div>
        <nav>
            <ul class="menu">
                <li><a href="index.php" class="aktif">Dashboard</a></li>
                <li><a href="komoditas.php">Data Komoditas</a></li>
                <li><a href="transaksi_tambah.php">Input Transaksi</a></li>
                <li><a href="transaksi_riwayat.php">Riwayat Transaksi</a></li>
            </ul>
        </nav>
        <div class="user-panel">
            <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
            <form class="form-inline" action="logout.php" method="post">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
    </header>
    <main>
        <section class="hero-banner">
            <h2>Selamat Datang di Sistem Informasi Manajemen Perkebunan Sawit</h2>
            <p>Petugas Aktif: <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]);
            ?></strong> (<?php echo htmlspecialchars($_SESSION["jabatan"]); ?>)</p>
        </section>
        <section class="grid-kartu">
            <article class="kartu">
                <h3>Jenis Komoditas</h3>
                <p class="angka-besar"><?php echo (int) ($data_komoditas["total_komoditas"] ?? 0); ?> Jenis</p>
                <p class="keterangan">Jumlah hasil panen & olahan sawit</p>
            </article>
            <article class="kartu">
                <h3>Total Stok Gudang / Kebun</h3>
                <p class="angka-besar"><?php echo (int) ($data_komoditas["total_stok"] ?? 0); ?> Kg</p>
                <p class="keterangan">Akumulasi keseluruhan stok</p>
            </article>
            <article class="kartu">
                <h3>Total Transaksi</h3>
                <p class="angka-besar"><?php echo (int) ($data_transaksi["total_transaksi"] ?? 0); ?> Transaksi</p>
                <p class="keterangan">Tercatat di sistem</p>
            </article>
            <article class="kartu">
                <h3>Total Distribusi</h3>
                <p class="angka-besar format-rupiah"> <?php echo (int) ($data_transaksi["total_pendapatan"] ?? 0); ?></p>
                <p class="keterangan">Akumulasi nilai distribusi</p>
            </article>
        </section>

        <section class="kontainer-konten">
            <div class="header-bagian">
                <h2>5 Transaksi Penjualan / Distribusi Terbaru</h2>
                <a href="transaksi_tambah.php" class="btn-tambah">+ Buat Transaksi Baru</a>
            </div>

            <?php if ($hasil_terbaru && mysqli_num_rows($hasil_terbaru) > 0) { ?>
                <div class="tabel-responsif">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Nama Mitra</th>
                                <th>Total</th>
                                <th>Aksi    </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($baris = mysqli_fetch_assoc($hasil_terbaru)) { ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row["no_transaksi"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row["tanggal"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["nama_mitra"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["nama_lengkap"]); ?></td>
                                    <td class="format-rupiah"><?php echo (int) $row["total"]; ?></td>
                                    <td>
                                        <a href="transaksi_detail.php?id=<?php echo (int) $row["id"]; ?>" class="btn-kecil">Detail</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php mysqli_free_result($hasil_terbaru); ?>
            <?php } else { ?>
                <p>Tidak ada transaksi terbaru.</p>
            <?php } ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Sistem Informasi Manajemen Perkebuan Sawit</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
<?php mysqli_close($koneksi); ?>