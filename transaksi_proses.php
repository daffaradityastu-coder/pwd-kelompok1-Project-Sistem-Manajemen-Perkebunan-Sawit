<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    mysqli_close($koneksi);
    header("Location: transaksi_tambah.php");
    exit;
}

$no_transaksi = isset($_POST["no_transaksi"]) ? trim($_POST["no_transaksi"]) : "";
$tanggal = isset($_POST["tanggal"]) ? trim($_POST["tanggal"]) : "";
$nama_mitra = isset($_POST["nama_mitra"]) ? trim($_POST["nama_mitra"]) : "";
$keterangan = isset($_POST["keterangan"]) ? trim($_POST["keterangan"]) : "";
$user_id = (int) $_SESSION["user_id"];

$komoditas_ids = isset($_POST["komoditas_id"]) ? $_POST["komoditas_id"] : array();
$jumlahs = isset($_POST["jumlah"]) ? $_POST["jumlah"] : array();

$errors = array();

if (empty($no_transaksi)) {
    $errors[] = "Nomor transaksi tidak valid.";
}
if (empty($tanggal) || strlen($tanggal) !== 10) {
    $errors[] = "Tanggal transaksi wajib diisi.";
}
if (empty($nama_mitra)) {
    $errors[] = "Nama mitra pabrik / pembeli wajib diisi.";
}

// Validasi dan rekap item transaksi dari database agar harga & stok terjamin valid
$item_valid = array();
$total_transaksi = 0;

if (!empty($komoditas_ids)) {
    foreach ($komoditas_ids as $index => $kmd_id_raw) {
        $kmd_id_str = trim((string) $kmd_id_raw);
        $jml_str = isset($jumlahs[$index]) ? trim((string) $jumlahs[$index]) : "";

        if ($kmd_id_str === "" || !ctype_digit($kmd_id_str)) {
            $errors[] = "Komoditas pada baris ke-" . ($index + 1) . " wajib dipilih.";
            continue;
        }
        if ($jml_str === "" || !ctype_digit($jml_str) || (int) $jml_str <= 0) {
            $errors[] = "Jumlah kirim pada baris ke-" . ($index + 1) . " wajib lebih dari 0.";
            continue;
        }

        $kmd_id = (int) $kmd_id_str;
        $jml = (int) $jml_str;

        $sql_kmd = "SELECT id, nama_komoditas, harga_satuan, stok FROM komoditas WHERE id = ?";
        $stmt_kmd = mysqli_prepare($koneksi, $sql_kmd);
        mysqli_stmt_bind_param($stmt_kmd, "i", $kmd_id);
        mysqli_stmt_execute($stmt_kmd);
        $res_kmd = mysqli_stmt_get_result($stmt_kmd);
        $data_kmd = mysqli_fetch_assoc($res_kmd);
        mysqli_stmt_close($stmt_kmd);

        if (!$data_kmd) {
            $errors[] = "Data komoditas pada baris ke-" . ($index + 1) . " tidak ditemukan.";
        } elseif ($jml > (int) $data_kmd["stok"]) {
            $errors[] = "Stok tidak mencukupi untuk " . $data_kmd["nama_komoditas"] . " (tersedia: " . (int) $data_kmd["stok"] . ").";
        } else {
            $harga = (int) $data_kmd["harga_satuan"];
            $subtotal = $harga * $jml;
            $total_transaksi = $total_transaksi + $subtotal;

            $item_valid[] = array(
                "komoditas_id" => $kmd_id,
                "jumlah" => $jml,
                "harga_satuan" => $harga,
                "subtotal" => $subtotal
            );
        }
    }
}

if (empty($item_valid) && empty($errors)) {
    $errors[] = "Minimal harus terdapat satu item komoditas dalam transaksi.";
}

if (empty($errors)) {
    // 1. Simpan Header Transaksi
    $sql_trx = "INSERT INTO transaksi (no_transaksi, tanggal, nama_mitra, user_id, total, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_trx = mysqli_prepare($koneksi, $sql_trx);
    mysqli_stmt_bind_param($stmt_trx, "sssiis", $no_transaksi, $tanggal, $nama_mitra, $user_id, $total_transaksi, $keterangan);

    if (mysqli_stmt_execute($stmt_trx)) {
        mysqli_stmt_close($stmt_trx);

        // Ambil ID transaksi yang baru disimpan berdasarkan no_transaksi unik
        $sql_get = "SELECT id FROM transaksi WHERE no_transaksi = ?";
        $stmt_get = mysqli_prepare($koneksi, $sql_get);
        mysqli_stmt_bind_param($stmt_get, "s", $no_transaksi);
        mysqli_stmt_execute($stmt_get);
        $res_get = mysqli_stmt_get_result($stmt_get);
        $row_trx = mysqli_fetch_assoc($res_get);
        $transaksi_id = (int) $row_trx["id"];
        mysqli_stmt_close($stmt_get);

        // 2. Simpan Rincian ke detail_transaksi & Kurangi Stok Komoditas Otomatis
        foreach ($item_valid as $item) {
            $sql_det = "INSERT INTO detail_transaksi (transaksi_id, komoditas_id, jumlah, harga_satuan, subtotal)
                        VALUES (?, ?, ?, ?, ?)";
            $stmt_det = mysqli_prepare($koneksi, $sql_det);
            mysqli_stmt_bind_param($stmt_det, "iiiii", $transaksi_id, $item["komoditas_id"], $item["jumlah"], $item["harga_satuan"], $item["subtotal"]);
            mysqli_stmt_execute($stmt_det);
            mysqli_stmt_close($stmt_det);

            $sql_stok = "UPDATE komoditas SET stok = stok - ? WHERE id = ?";
            $stmt_stok = mysqli_prepare($koneksi, $sql_stok);
            mysqli_stmt_bind_param($stmt_stok, "ii", $item["jumlah"], $item["komoditas_id"]);
            mysqli_stmt_execute($stmt_stok);
            mysqli_stmt_close($stmt_stok);
        }

        mysqli_close($koneksi);
        header("Location: transaksi_detail.php?id=" . $transaksi_id . "&status=sukses");
        exit;
    } else {
        $errors[] = "Gagal menyimpan transaksi: " . mysqli_stmt_error($stmt_trx);
        mysqli_stmt_close($stmt_trx);
    }
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Transaksi | SIM Perkebunan Sawit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="kontainer-konten form-sedang">
        <h2>Transaksi Belum Dapat Disimpan</h2>
        <div class="pesan-gagal">
            <p>Perbaiki kesalahan berikut terlebih dahulu:</p>
            <ul>
                <?php foreach ($errors as $err) { ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php } ?>
            </ul>
        </div>
        <p><a href="javascript:history.back()" class="btn-sekunder">&laquo; Kembali ke Form Transaksi</a></p>
    </main>
</body>
</html>
