<?php
// config.php
$conn = mysqli_connect("localhost", "root", "", "db_booking_lab");
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi proteksi halaman
function protect_page() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>