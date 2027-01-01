<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit;
}
$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="login">
    <h1>Login Kebun Sawit</h1>
    <p class="pesan"><?php echo htmlspecialchars($error); ?></p>
    <form action="proses_login.php" method="post" class="validasi">
        <label>Username <input type="text" name="username" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button type="submit" name="login">Login</button>
    </form>
</main>
<script src="assets/script.js"></script>
</body>
</html>
