<?php
require_once "auth.php";
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari !== "") {
    $kata_kunci = "%" . $cari . "%";
    $sql = "SELECT id, kode_komoditas, nama_komoditas, blok_asal, satuan, harga_satuan, stok
            FROM komoditas
            WHERE kode_komoditas LIKE ? OR nama_komoditas LIKE ? OR blok_asal LIKE ?
            ORDER BY id DESC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $kata_kunci, $kata_kunci, $kata_kunci);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT id, kode_komoditas, nama_komoditas, blok_asal, satuan, harga_satuan, stok
            FROM komoditas
            ORDER BY id DESC";
    $hasil = mysqli_query($koneksi, $sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master Komoditas | SIM Perkebunan Sawit</title>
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
                <li><a href="komoditas.php" class="aktif">Data Komoditas</a></li>
                <li><a href="transaksi_tambah.php">Input Transaksi</a></li>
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
            <div class="header-bagian">
                <h2>Data Master Komoditas & Blok Kebun Sawit</h2>
                <a href="tambah_komoditas.php" class="btn-utama">+ Tambah Komoditas</a>
            </div>

            <?php if ($status === "tambah_sukses") { ?>
                <p class="pesan-sukses">Data komoditas sawit berhasil ditambahkan.</p>
            <?php } elseif ($status === "edit_sukses") { ?>
                <p class="pesan-sukses">Data komoditas sawit berhasil diperbarui.</p>
            <?php } elseif ($status === "hapus_sukses") { ?>
                <p class="pesan-sukses">Data komoditas sawit berhasil dihapus.</p>
            <?php } elseif ($status === "gagal_relasi") { ?>
                <p class="pesan-gagal">Komoditas tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.</p>
            <?php } elseif ($status === "id_tidak_valid") { ?>
                <p class="pesan-gagal">ID komoditas tidak valid atau tidak ditemukan.</p>
            <?php } ?>

            <!-- Form Pencarian Data Master -->
            <form action="komoditas.php" method="get" class="form-cari">
                <input type="text" name="cari" value="<?php echo htmlspecialchars($cari); ?>" placeholder="Cari kode, nama komoditas, atau blok kebun...">
                <button type="submit" class="btn-sekunder">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="komoditas.php" class="btn-reset-link">Reset</a>
                <?php } ?>
            </form>

            <?php if ($hasil && mysqli_num_rows($hasil) > 0) { ?>
                <div class="tabel-responsif">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Komoditas</th>
                                <th>Blok Asal</th>
                                <th>Satuan</th>
                                <th>Harga Satuan</th>
                                <th>Stok Tersedia</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($baris["kode_komoditas"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($baris["nama_komoditas"]); ?></td>
                                    <td><?php echo htmlspecialchars($baris["blok_asal"]); ?></td>
                                    <td><?php echo htmlspecialchars($baris["satuan"]); ?></td>
                                    <td class="format-rupiah"><?php echo (int) $baris["harga_satuan"]; ?></td>
                                    <td><?php echo (int) $baris["stok"]; ?> <?php echo htmlspecialchars($baris["satuan"]); ?></td>
                                    <td>
                                        <a href="edit_komoditas.php?id=<?php echo (int) $baris["id"]; ?>" class="btn-kecil">Ubah</a>
                                        <form class="form-inline" action="hapus_komoditas.php" method="post" onsubmit="return confirm('Yakin ingin menghapus komoditas <?php echo htmlspecialchars($baris['nama_komoditas']); ?>?');">
                                            <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                                            <button type="submit" class="btn-hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php mysqli_free_result($hasil); ?>
            <?php } else { ?>
                <p>Data komoditas sawit tidak ditemukan.</p>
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
