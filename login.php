<?php
include 'config.php';
$msg = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($result);

    if (!$user) { $msg = "Username tidak ditemukan"; }
    elseif (!password_verify($password, $user['password'])) { $msg = "Password tidak valid"; }
    else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Login</title></head>
<body>
    <div class="container" style="max-width: 400px;">
        <div class="card">
            <h2>LOGIN</h2>
            <p>Selamat Datang Kembali</p>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <p style="color:red;"><?= $msg ?></p>
                <button type="submit" name="login" class="btn">Masuk</button>
            </form>
            <p>Belum punya akun? <a href="register.php">Register</a></p>
        </div>
    </div>
</body>
</html>