<?php
include 'config.php';
protect_page();
$id = $_GET['id'];
$msg = "";

// Ambil data lama 
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE id='$id'"));

if (isset($_POST['update'])) {
    $lab_id = $_POST['lab_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Cek bentrok kecuali untuk ID yang sedang diedit
    $check = mysqli_query($conn, "SELECT * FROM bookings WHERE lab_id='$lab_id' AND booking_date='$date' AND start_time='$time' AND id != '$id'");
    
    if (mysqli_num_rows($check) > 0) {
        $msg = "Waktu yang dipilih sudah tidak tersedia"; // [cite: 145]
    } else {
        mysqli_query($conn, "UPDATE bookings SET lab_id='$lab_id', booking_date='$date', start_time='$time' WHERE id='$id'");
        header("Location: dashboard.php");
    }
}
$labs = mysqli_query($conn, "SELECT * FROM laboratories");
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Edit Pinjaman</title></head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="card">
            <h2>Silahkan Masukkan Data</h2> <p style="color:red;"><?= $msg ?></p>
            <form method="POST">
                <select name="lab_id">
                    <?php while($l = mysqli_fetch_assoc($labs)): ?>
                        <option value="<?= $l['id'] ?>" <?= ($l['id'] == $data['lab_id']) ? 'selected' : '' ?>><?= $l['name'] ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="date" name="date" value="<?= $data['booking_date'] ?>">
                <div style="margin: 10px 0;">
                    <?php $times = ['08:00:00', '10:30:00', '13:00:00', '15:30:00']; 
                    foreach($times as $t): ?>
                        <input type="radio" name="time" value="<?= $t ?>" <?= ($t == $data['start_time']) ? 'checked' : '' ?>> <?= substr($t, 0, 5) ?>
                    <?php endforeach; ?>
                </div>
                <button type="submit" name="update" class="btn">UBAH PINJAMAN</button> <a href="dashboard.php" class="btn btn-danger">BATALKAN</a>
            </form>
        </div>
    </div>
</body>
</html>