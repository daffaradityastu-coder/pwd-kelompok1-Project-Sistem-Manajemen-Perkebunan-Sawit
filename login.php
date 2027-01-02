<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Informasi Manajemen Perkebunan Sawit</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="halaman-login">
    <main class="kotak-login">
        <header class="header-login">
            <h1>SIM Perkebunan Sawit</h1>
            <p>Silakan masuk untuk mengelola data kebun & transaksi panen</p>
        </header>

        <?php if ($error !== "") { ?>
            <p class="pesan-gagal"><?php echo htmlspecialchars($error); ?></p>
        <?php } elseif ($status === "logout") { ?>
            <p class="pesan-sukses">Anda telah berhasil logout dari sistem.</p>
        <?php } elseif ($status === "harus_login") { ?>
            <p class="pesan-gagal">Akses ditolak. Silakan login terlebih dahulu.</p>
        <?php } ?>

        <form id="form-login" action="proses_login.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" placeholder="Masukkan username" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" maxlength="100" placeholder="Masukkan password" required>

            <button type="submit" name="login" class="btn-utama btn-penuh">Masuk ke Sistem</button>
        </form>

        <footer class="footer-login">
            <p>Akun Demo: <strong>admin</strong> | Password: <strong>password</strong></p>
        </footer>
    </main>
    <script src="js/script.js"></script>
</body>
</html>
