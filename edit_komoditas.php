<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : (isset($_POST["id"]) ? trim($_POST["id"]) : "");

if ($id === "" || !ctype_digit($id)) {
    mysqli_close($koneksi);
    header("Location: komoditas.php?status=id_tidak_valid");
    exit;
}

$id_angka = (int) $id;
$errors = array();
$daftar_satuan = array("Kg", "Ton", "Janjang");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode_komoditas = isset($_POST["kode_komoditas"]) ? trim($_POST["kode_komoditas"]) : "";
    $nama_komoditas = isset($_POST["nama_komoditas"]) ? trim($_POST["nama_komoditas"]) : "";
    $blok_asal = isset($_POST["blok_asal"]) ? trim($_POST["blok_asal"]) : "";
    $satuan = isset($_POST["satuan"]) ? trim($_POST["satuan"]) : "";
    $harga_satuan = isset($_POST["harga_satuan"]) ? trim($_POST["harga_satuan"]) : "";
    $stok = isset($_POST["stok"]) ? trim($_POST["stok"]) : "";

    if (empty($kode_komoditas)) {
        $errors[] = "Kode komoditas wajib diisi.";
    }
    if (empty($nama_komoditas)) {
        $errors[] = "Nama komoditas wajib diisi.";
    }
    if (empty($blok_asal)) {
        $errors[] = "Blok asal kebun wajib diisi.";
    }
    if (empty($satuan) || !in_array($satuan, $daftar_satuan, true)) {
        $errors[] = "Satuan wajib dipilih dengan benar.";
    }
    if ($harga_satuan === "" || !ctype_digit($harga_satuan) || (int) $harga_satuan <= 0) {
        $errors[] = "Harga satuan wajib berupa angka lebih dari 0.";
    }
    if ($stok === "" || !ctype_digit($stok)) {
        $errors[] = "Stok wajib berupa angka bulat (minimal 0).";
    }

    if (empty($errors)) {
        $harga_angka = (int) $harga_satuan;
        $stok_angka = (int) $stok;

        $sql_update = "UPDATE komoditas
                       SET kode_komoditas = ?, nama_komoditas = ?, blok_asal = ?, satuan = ?, harga_satuan = ?, stok = ?
                       WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql_update);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssiii", $kode_komoditas, $nama_komoditas, $blok_asal, $satuan, $harga_angka, $stok_angka, $id_angka);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: komoditas.php?status=edit_sukses");
                exit;
            } else {
                $errors[] = "Gagal mengubah data: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Kesalahan query database: " . mysqli_error($koneksi);
        }
    }
} else {
    $sql_select = "SELECT id, kode_komoditas, nama_komoditas, blok_asal, satuan, harga_satuan, stok
                   FROM komoditas WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql_select);
    mysqli_stmt_bind_param($stmt, "i", $id_angka);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$data) {
        mysqli_close($koneksi);
        header("Location: komoditas.php?status=id_tidak_valid");
        exit;
    }

    $kode_komoditas = $data["kode_komoditas"];
    $nama_komoditas = $data["nama_komoditas"];
    $blok_asal = $data["blok_asal"];
    $satuan = $data["satuan"];
    $harga_satuan = (string) $data["harga_satuan"];
    $stok = (string) $data["stok"];
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Komoditas | SIM Perkebunan Sawit</title>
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
        <section class="kontainer-konten form-sedang">
            <h2>Ubah Data Komoditas Sawit</h2>

            <?php if (!empty($errors)) { ?>
                <div class="pesan-gagal">
                    <ul>
                        <?php foreach ($errors as $err) { ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <form id="form-komoditas" action="edit_komoditas.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id_angka; ?>">

                <label for="kode_komoditas">Kode Komoditas</label>
                <input type="text" id="kode_komoditas" name="kode_komoditas" value="<?php echo htmlspecialchars($kode_komoditas); ?>" maxlength="20" required>

                <label for="nama_komoditas">Nama Komoditas / Produk Sawit</label>
                <input type="text" id="nama_komoditas" name="nama_komoditas" value="<?php echo htmlspecialchars($nama_komoditas); ?>" maxlength="100" required>

                <label for="blok_asal">Blok Kebun / Lokasi Asal</label>
                <input type="text" id="blok_asal" name="blok_asal" value="<?php echo htmlspecialchars($blok_asal); ?>" maxlength="50" required>

                <label for="satuan">Satuan</label>
                <select id="satuan" name="satuan" required>
                    <option value="Kg" <?php if ($satuan === "Kg") { echo "selected"; } ?>>Kg</option>
                    <option value="Ton" <?php if ($satuan === "Ton") { echo "selected"; } ?>>Ton</option>
                    <option value="Janjang" <?php if ($satuan === "Janjang") { echo "selected"; } ?>>Janjang</option>
                </select>

                <label for="harga_satuan">Harga Satuan (Rp)</label>
                <input type="number" id="harga_satuan" name="harga_satuan" value="<?php echo htmlspecialchars($harga_satuan); ?>" min="1" required>

                <label for="stok">Stok Tersedia</label>
                <input type="number" id="stok" name="stok" value="<?php echo htmlspecialchars($stok); ?>" min="0" required>

                <div class="grup-tombol">
                    <button type="submit" class="btn-utama">Simpan Perubahan</button>
                    <a href="komoditas.php" class="btn-sekunder">Batal</a>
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
