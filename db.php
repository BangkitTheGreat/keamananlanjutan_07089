<?php
require_once 'config.php';

// Memulai session di setiap halaman
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Membuat koneksi PDO
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set mode error PDO ke exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Die dengan pesan error jika koneksi gagal
    die("ERROR: Tidak dapat terhubung ke database. " . $e->getMessage());
}
?>