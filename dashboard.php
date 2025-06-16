<?php
require_once 'db.php';

// Cek apakah pengguna sudah login, jika tidak, redirect ke halaman login
if(!isset($_SESSION["user_id"])){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
        <p class="text-center">Anda telah berhasil masuk ke halaman dashboard.</p>
        <p class="text-center"><a href="logout.php">Logout</a></p>
    </div>
</body>
</html>