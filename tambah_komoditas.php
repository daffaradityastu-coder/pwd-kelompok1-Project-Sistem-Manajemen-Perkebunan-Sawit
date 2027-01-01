<?php
require_once "auth.php";
require_once "koneksi.php";

$kode_komoditas = "";
$nama_komoditas = "";
$blok_asal = "";
$satuan = "Kg";
$harga_satuan = "";
$stok = ""; 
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
    } elseif (strlen($kode_komoditas) > 20) {
        $errors[] = "Kode komoditas maksimal 20 karakter.";
    }

    if (empty($nama_komoditas)) {
        $errors[] = "Nama komoditas wajib diisi.";
    } elseif (strlen($nama_komoditas) > 100) {
        $errors[] = "Nama komoditas maksimal 100 karakter.";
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

        $sql = "INSERT INTO komoditas (kode_komoditas, nama_komoditas, blok_asal, satuan, harga_satuan, stok)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssii", $kode_komoditas, $nama_komoditas, $blok_asal, $satuan, $harga_angka, $stok_angka);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: komoditas.php?status=tambah_sukses");
                exit;
            } else {
                $errors[] = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Kesalahan query database: " . mysqli_error($koneksi);
        }
    }
}

mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Komoditas | SIM Perkebunan Sawit</title>
    <link rel="stylesheet" href="style.css">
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
            <h2>Tambah Data Komoditas Sawit</h2>

            <?php if (!empty($errors)) { ?>
                <div class="pesan-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php } ?>
                            
            <form id="form-komoditas" action="tambah_komoditas.php" method="post">
                <label for="kode_komoditas">Kode Komoditas</label>
                <input type="text" id="kode_komoditas" name="kode_komoditas" value="<?php echo htmlspecialchars($kode_komoditas); ?>" placeholder="Contoh: KMD-006" maxlength="20" required>

                <label for="nama_komoditas">Nama Komoditas / Produk Sawit</label>
                <input type="text" id="nama_komoditas" name="nama_komoditas" value="<?php echo htmlspecialchars($nama_komoditas); ?>" placeholder="Contoh: TBS Grade A" maxlength="100" required>

                <label for="blok_asal">Blok Kebun / Lokasi Asal</label>
                <input type="text" id="blok_asal" name="blok_asal" value="<?php echo htmlspecialchars($blok_asal); ?>" placeholder="Contoh: Blok C1 - Afdeling III" maxlength="50" required>

                <label for="satuan">Satuan</label>
                <select id="satuan" name="satuan" required>
                    <option value="Kg" <?php if ($satuan === "Kg") { echo "selected"; } ?>>Kg</option>
                    <option value="Ton" <?php if ($satuan === "Ton") { echo "selected"; } ?>>Ton</option>
                    <option value="Janjang" <?php if ($satuan === "Janjang") { echo "selected"; } ?>>Janjang</option>
                </select>

                <label for="harga_satuan">Harga Satuan (Rp)</label>
                <input type="number" id="harga_satuan" name="harga_satuan" value="<?php echo htmlspecialchars($harga_satuan); ?>" min="1" placeholder="Contoh: 2900" required>

                <label for="stok">Stok Awal</label>
                <input type="number" id="stok" name="stok" value="<?php echo htmlspecialchars($stok); ?>" min="0" placeholder="Contoh: 5000" required>

                <div class="grup-tombol">
                    <button type="submit" class="btn-utama">Simpan Komoditas</button>
                    <a href="komoditas.php" class="btn-sekunder">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Informasi Manajemen Perkebunan Sawit - Program Studi D3 Teknik Informatika</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>