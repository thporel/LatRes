<?php
include 'config.php';
protect_page();
$user_id = $_SESSION['user_id'];

// Query 5 data terbaru berdasarkan created_at 
$sql = "SELECT b.id, l.name, b.booking_date, b.start_time, b.created_at 
        FROM bookings b JOIN laboratories l ON b.lab_id = l.id 
        WHERE b.user_id = '$user_id' 
        ORDER BY b.created_at DESC LIMIT 5";
$history = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Riwayat</title></head>
<body>
    <nav><span>LAB BOOKING</span><div><a href="dashboard.php">Home</a><a href="history.php">Riwayat</a><a href="logout.php">Logout</a></div></nav>
    <div class="container">
        <div class="card">
            <h2>Cek riwayat peminjamanmu disini</h2> <table border="1" width="100%" style="border-collapse: collapse; text-align: left;">
                <thead style="background: #1e40af; color: white;">
                    <tr>
                        <th style="padding: 10px;">ID</th> <th>Nama Laboratorium</th> <th>Waktu Peminjaman</th> </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($history)): ?>
                    <tr>
                        <td style="padding: 10px;"><?= sprintf("%02d", $row['id']) ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['booking_date'])) ?> <?= substr($row['start_time'], 0, 5) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>