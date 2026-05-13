<?php
include 'config.php';
protect_page();
$msg = "";

if (isset($_POST['submit'])) {
    $lab_id = $_POST['lab_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $user_id = $_SESSION['user_id'];

    // Validasi apakah waktu sudah dipesan orang lain (cek bentrok) [cite: 4, 145]
    $check = mysqli_query($conn, "SELECT * FROM bookings WHERE lab_id='$lab_id' AND booking_date='$date' AND start_time='$time'");
    
    if (mysqli_num_rows($check) > 0) {
        $msg = "Waktu yang dipilih sudah tidak tersedia"; // [cite: 145]
    } else {
        $sql = "INSERT INTO bookings (user_id, lab_id, booking_date, start_time) VALUES ('$user_id', '$lab_id', '$date', '$time')";
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php");
        }
    }
}

$labs = mysqli_query($conn, "SELECT * FROM laboratories");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Tambah Pinjaman</title></head>
<body>
    <nav><span>LAB BOOKING</span><div><a href="dashboard.php">Home</a><a href="history.php">Riwayat</a><a href="logout.php">Logout</a></div></nav>
    <div class="container" style="max-width: 600px;">
        <div class="card">
            <h2>Silahkan Masukkan Data</h2> <p style="color:red;"><?= $msg ?></p>
            <form method="POST">
                <label>Nama Laboratorium</label> <select name="lab_id" required>
                    <?php while($l = mysqli_fetch_assoc($labs)): ?>
                        <option value="<?= $l['id'] ?>"><?= $l['name'] ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Tanggal Pertemuan</label> <input type="date" name="date" required>

                <label>Jam Mulai</label> <div style="margin: 10px 0;">
                    <input type="radio" name="time" value="08:00:00" checked> 08:00
                    <input type="radio" name="time" value="10:30:00"> 10:30
                    <input type="radio" name="time" value="13:00:00"> 13:00
                    <input type="radio" name="time" value="15:30:00"> 15:30
                </div>

                <button type="submit" name="submit" class="btn">AJUKAN PINJAMAN</button> <a href="dashboard.php" class="btn btn-danger">BATALKAN</a> </form>
        </div>
    </div>
</body>
</html>