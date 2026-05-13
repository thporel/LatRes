<?php
include 'config.php';
$msg = "";

if (isset($_POST['register'])) {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $msg = "Format email tidak valid"; }
    elseif (strlen($username) > 20) { $msg = "Username tidak boleh lebih dari 20 karakter"; }
    elseif (strlen($password) < 6) { $msg = "Password minimal terdiri dari 6 karakter"; }
    else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (email, username, password) VALUES ('$email', '$username', '$hashed_password')";
        if (mysqli_query($conn, $sql)) { header("Location: login.php"); }
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Register</title></head>
<body>
    <div class="container" style="max-width: 400px;">
        <div class="card">
            <h2>REGISTER</h2>
            <p>Mulai ajukan peminjaman lab</p>
            <form method="POST">
                <input type="text" name="email" placeholder="email" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <p style="color:red;"><?= $msg ?></p>
                <button type="submit" name="register" class="btn">Buat Akun</button>
            </form>
            <p>Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>