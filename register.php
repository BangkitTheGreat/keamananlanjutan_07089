<?php
require_once 'db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = '<div class="message error">Username dan password tidak boleh kosong.</div>';
    } else {
        // Cek apakah username sudah ada
        $sql = "SELECT id FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);

        if ($stmt->rowCount() > 0) {
            $message = '<div class="message error">Username sudah terdaftar.</div>';
        } else {
            // Hash password dengan Bcrypt 
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Simpan pengguna baru ke database
            $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute(['username' => $username, 'password' => $hashed_password])) {
                header("location: login.php?status=registered");
                exit;
            } else {
                $message = '<div class="message error">Terjadi kesalahan. Coba lagi.</div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registrasi</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <form action="register.php" method="post">
            <h2>Buat Akun</h2>
            <?php echo $message; ?>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" value="Daftar">
            </div>
            <p class="text-center">Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
        </form>
    </div>
</body>
</html>