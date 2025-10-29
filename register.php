<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: /anime-watchlist/index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password tidak boleh kosong.';
    } elseif (strlen($username) > 50) {
        $error = 'Username maksimal 50 karakter.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal harus 6 karakter.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah digunakan. Silakan pilih yang lain.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
                $stmt->execute([
                    ':username' => $username,
                    ':password' => $hashedPassword
                ]);
                $success = 'Registrasi berhasil! Silakan <a href="/anime-watchlist/login.php">login</a>.';
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan pada server. Registrasi gagal.';
            }
        }
    }
}

$page_title = "Register";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - AniWatch</title>
    <link rel="stylesheet" href="/anime-watchlist/public/css/style.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .auth-container { width: 100%; max-width: 400px; padding: 2rem; background-color: #212121; border: 1px solid #333; border-radius: 8px; }
        .auth-title { text-align: center; margin-bottom: 1.5rem; font-size: 1.75rem; }
        .form-group { margin-bottom: 1rem; }
        .form-control { width: 100%; padding: 0.75rem 1rem; }
        .btn-full { width: 100%; padding: 0.75rem; margin-top: 1rem; }
        .auth-link { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; }
        .error-message { color: #f44336; background-color: rgba(244, 67, 54, 0.1); border: 1px solid #f44336; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; text-align: center; }
        .success-message { color: #4caf50; background-color: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1 class="auth-title">Register</h1>
        <?php if ($error): ?><div class="error-message"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($success): ?><div class="success-message"><?php echo $success; ?></div><?php endif; ?>
        <form action="/anime-watchlist/register.php" method="post" autocomplete="off">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" maxlength="50" required>
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" minlength="6" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Daftar</button>
        </form>
        <div class="auth-link">
            <p>Sudah punya akun? <a href="/anime-watchlist/login.php">Login di sini</a></p>
        </div>
    </div>
</body>
</html>