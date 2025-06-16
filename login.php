<?php
require_once 'db.php';
$message = '';

// Cek status setelah registrasi
if(isset($_GET['status']) && $_GET['status'] == 'registered'){
    $message = '<div class="message success">Registrasi berhasil! Silakan login.</div>';
}
if(isset($_GET['status']) && $_GET['status'] == 'loggedout'){
    $message = '<div class="message success">Anda telah berhasil logout.</div>';
}

// Implementasi Rate Limiting 
$max_attempts = 5;
$lockout_time = 120; // 2 menit

if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= $max_attempts) {
    if (time() - $_SESSION['last_attempt_time'] < $lockout_time) {
        $remaining_time = $lockout_time - (time() - $_SESSION['last_attempt_time']);
        $message = '<div class="message error">Terlalu banyak percobaan login. Coba lagi dalam ' . $remaining_time . ' detik.</div>';
    } else {
        unset($_SESSION['login_attempts']);
        unset($_SESSION['last_attempt_time']);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($remaining_time)) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = '<div class="message error">Username dan password wajib diisi.</div>';
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        // Verifikasi password 
        if ($user && password_verify($password, $user['password'])) {
            // Jika sukses, reset rate limiter dan set session
            unset($_SESSION['login_attempts']);
            unset($_SESSION['last_attempt_time']);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("location: dashboard.php");
            exit;
        } else {
            // Jika gagal, catat percobaan
            if (!isset($_SESSION['login_attempts'])) {
                $_SESSION['login_attempts'] = 1;
            } else {
                $_SESSION['login_attempts']++;
            }
            $_SESSION['last_attempt_time'] = time();
            $message = '<div class="message error">Username atau password salah.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <form action="login.php" method="post">
            <h2>Login</h2>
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
                <input type="submit" class="btn" value="Login">
            </div>
            <p class="text-center">Belum punya akun? <a href="register.php">Daftar sekarang</a>.</p>
        </form>
    </div>
</body>
</html>