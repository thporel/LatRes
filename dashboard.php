<?php
include 'config.php';
protect_page();

$search = $_GET['search'] ?? "";
$user_id = $_SESSION['user_id'];

// Ambil Laboratorium
$labs = mysqli_query($conn, "SELECT * FROM laboratories WHERE name LIKE '%$search%'");

// Ambil Booking Aktif User
$bookings = mysqli_query($conn, "SELECT b.*, l.name FROM bookings b JOIN laboratories l ON b.lab_id = l.id WHERE b.user_id = '$user_id' ORDER BY b.created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Dashboard</title></head>
<body>
    <nav>
        <span>LAB BOOKING</span>
        <div><a href="dashboard.php">Home</a> <a href="history.php">Riwayat</a> <a href="logout.php">Logout</a></div>
    </nav>
    <div class="container">
        <form method="GET" style="display:flex; gap:10px;">
            <input type="text" name="search" placeholder="Cari laboratorium..." value="<?= $search ?>">
            <button type="submit" class="btn">Filter</button>
        </form>

        <h3>Laboratorium yang tersedia hari ini</h3>
        <div class="grid-container">
            <?php while($lab = mysqli_fetch_assoc($labs)): ?>
            <div class="card">
                <h4><?= $lab['name'] ?></h4>
                <div class="time-slot">08:00</div> <div class="time-slot">10:30</div> 
                <div class="time-slot">13:00</div> <div class="time-slot">15:30</div>
            </div>
            <?php endwhile; ?>
        </div>

        <h3>Ajuan pinjaman saat ini</h3>
        <div class="grid-container">
            <?php while($row = mysqli_fetch_assoc($bookings)): ?>
            <div class="card">
                <h4><?= $row['name'] ?></h4>
                <p><?= $row['booking_date'] ?> (<?= $row['start_time'] ?>)</p>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn">EDIT</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus?')">HAPUS</a>
            </div>
            <?php endwhile; ?>
        </div>
        <a href="add.php" class="btn" style="position:fixed; bottom:20px; right:20px; border-radius:50%; font-size:24px;">+</a>
    </div>
</body>
</html>