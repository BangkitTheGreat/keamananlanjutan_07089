<?php
require_once 'db.php';

// Cek jika pengguna sudah login, arahkan ke dashboard
if(isset($_SESSION["user_id"])){
    header("location: dashboard.php");
    exit;
} else {
    // Jika belum, arahkan ke halaman login
    header("location: login.php");
    exit;
}
?>