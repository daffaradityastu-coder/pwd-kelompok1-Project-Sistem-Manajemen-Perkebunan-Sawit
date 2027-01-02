<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

if ($id === "" || !ctype_digit($id)) {
    mysqli_close($koneksi);
    header("Location: transaksi_riwayat.php");
    exit;
}

$id_angka = (int) $id;

// Query 1: Mengambil data utama transaksi beserta nama petugas (JOIN users)
$sql_header = "SELECT t.id, t.no_transaksi, t.tanggal, t.nama_mitra, t.total, t.keterangan, u.nama_lengkap, u.jabatan
               FROM transaksi t
               JOIN users u ON t.user_id = u.id
               WHERE t.id = ?";
$stmt_header = mysqli_prepare($koneksi, $sql_header);
mysqli_stmt_bind_param($stmt_header, "i", $id_angka);
mysqli_stmt_execute($stmt_header);
$res_header = mysqli_stmt_get_result($stmt_header);
$transaksi = mysqli_fetch_assoc($res_header);
mysqli_stmt_close($stmt_header);

// Query 2: Mengambil rincian item transaksi beserta info komoditas (JOIN komoditas)
$detail_items = array();
if ($transaksi) {
    $sql_detail = "SELECT d.id, d.jumlah, d.harga_satuan, d.subtotal, k.kode_komoditas, k.nama_komoditas, k.blok_asal, k.satuan
                   FROM detail_transaksi d
                   JOIN komoditas k ON d.komoditas_id = k.id
                   WHERE d.transaksi_id = ?
                   ORDER BY d.id ASC";
    $stmt_detail = mysqli_prepare($koneksi, $sql_detail);
    mysqli_stmt_bind_param($stmt_detail, "i", $id_angka);
    mysqli_stmt_execute($stmt_detail);
    $res_detail = mysqli_stmt_get_result($stmt_detail);

    while ($item = mysqli_fetch_assoc($res_detail)) {
        $detail_items[] = $item;
    }
    mysqli_stmt_close($stmt_detail);
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi | SIM Perkebunan Sawit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar tanpa-cetak">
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
            <?php if ($status === "sukses") { ?>
                <p class="pesan-sukses tanpa-cetak">Transaksi berhasil disimpan dan stok komoditas telah diperbarui.</p>
            <?php } ?>

            <?php if ($transaksi) { ?>
                <div class="header-bagian">
                    <div>
                        <h2>Nota / Detail Transaksi Perkebunan Sawit</h2>
                        <p>No. Transaksi: <strong><?php echo htmlspecialchars($transaksi["no_transaksi"]); ?></strong></p>
                    </div>
                    <div class="tanpa-cetak">
                        <button type="button" id="btn-cetak-nota" class="btn-utama">Cetak Struk / Nota</button>
                        <a href="transaksi_riwayat.php" class="btn-sekunder">Kembali</a>
                    </div>
                </div>

                <table class="tabel-info-transaksi">
                    <tr>
                        <th>Tanggal Pengiriman</th>
                        <td>: <?php echo htmlspecialchars($transaksi["tanggal"]); ?></td>
                        <th>Petugas Pencatat</th>
                        <td>: <?php echo htmlspecialchars($transaksi["nama_lengkap"]); ?> (<?php echo htmlspecialchars($transaksi["jabatan"]); ?>)</td>
                    </tr>
                    <tr>
                        <th>Mitra Pabrik / Pembeli</th>
                        <td>: <?php echo htmlspecialchars($transaksi["nama_mitra"]); ?></td>
                        <th>Keterangan / Armada</th>
                        <td>: <?php echo htmlspecialchars($transaksi["keterangan"] !== "" ? $transaksi["keterangan"] : "-"); ?></td>
                    </tr>
                </table>

                <h3>Rincian Item Komoditas Sawit</h3>
                <div class="tabel-responsif">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Komoditas</th>
                                <th>Blok Asal</th>
                                <th>Harga Satuan</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($detail_items as $det) { ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($det["kode_komoditas"]); ?></td>
                                    <td><?php echo htmlspecialchars($det["nama_komoditas"]); ?></td>
                                    <td><?php echo htmlspecialchars($det["blok_asal"]); ?></td>
                                    <td class="format-rupiah"><?php echo (int) $det["harga_satuan"]; ?></td>
                                    <td><?php echo (int) $det["jumlah"]; ?> <?php echo htmlspecialchars($det["satuan"]); ?></td>
                                    <td class="format-rupiah"><?php echo (int) $det["subtotal"]; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6">Total Pembayaran</th>
                                <th class="format-rupiah"><?php echo (int) $transaksi["total"]; ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php } else { ?>
                <p class="pesan-gagal">Data transaksi tidak ditemukan.</p>
                <p><a href="transaksi_riwayat.php" class="btn-sekunder">&laquo; Kembali ke Riwayat Transaksi</a></p>
            <?php } ?>
        </section>
    </main>

    <footer class="tanpa-cetak">
        <p>&copy; 2026 Sistem Informasi Manajemen Perkebunan Sawit - Program Studi D3 Teknik Informatika</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
