<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['username'])) {
    // Simpan pesan ke session
    $_SESSION['error'] = "Anda harus login terlebih dahulu!";
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
</head>
<body>
    <h2>Selamat datang, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Ini adalah halaman index yang hanya bisa diakses setelah login.</p>
    <a href="logout.php">Logout</a>
</body>
</html>