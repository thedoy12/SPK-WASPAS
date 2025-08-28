<?php
session_start();
include 'koneksi.php';

$error = '';

// Jika form login dikirim
if (isset($_POST['login'])) {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $password = trim($_POST['password']);

    // Ambil data user berdasarkan username
    $query = $conn->query("SELECT * FROM waspas_users WHERE username = '$username'");
    
    if ($query && $query->num_rows > 0) {
        $user = $query->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            $_SESSION['login']    = true;
            $_SESSION['id_user']  = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            // Arahkan ke halaman utama
            header('Location: index.php');
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SPK WASPAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/login.css">
</head>
<body style="background-image: url('assets/img/bg-waspas.png'); background-size: cover; background-position: center; background-repeat: no-repeat;"></bodystyle>

<div class="login-container">
    <h2 class="login-title">Login SPK WASPAS</h2>

    <?php if (!empty($error)): ?>
        <div class="login-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="login-form">
        <div class="login-form-group">
            <input type="text" name="username" class="login-input" placeholder="Username" required>
        </div>

        <div class="login-form-group">
            <input type="password" name="password" class="login-input" placeholder="Password" required>
        </div>

        <div class="login-form-group">
            <button type="submit" name="login" class="login-btn">Login</button>
        </div>
    </form>
</div>

</body>
</html>
