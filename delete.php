<?php
include 'config.php';
protect_page();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Pastikan hanya pemilik yang bisa menghapus
    mysqli_query($conn, "DELETE FROM bookings WHERE id='$id' AND user_id='$user_id'");
}
header("Location: dashboard.php");
?>