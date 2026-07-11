<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$car_id = $_GET['id'];
$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id=$car_id"));
if (isset($_POST['sewa'])) {
    $tgl_sewa = $_POST['tanggal_sewa'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $diff = (strtotime($tgl_kembali) - strtotime($tgl_sewa)) / (60*60*24);
    $total = $diff * $car['harga_sewa'];
    $user_id = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO rentals (user_id, car_id, tanggal_sewa, tanggal_kembali, total_harga) VALUES ($user_id, $car_id, '$tgl_sewa', '$tgl_kembali', $total)");
    mysqli_query($conn, "UPDATE cars SET status='disewa' WHERE id=$car_id");
    header('Location: daftar_sewa.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Sewa Mobil</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Sewa Mobil: <?= $car['merk'] . ' ' . $car['model'] ?></h2>
    <p>Harga per hari: Rp <?= number_format($car['harga_sewa'],0,',','.') ?></p>
    <form method="POST">
        <div class="mb-3"><label>Tanggal Sewa</label><input type="date" name="tanggal_sewa" class="form-control" required></div>
        <div class="mb-3"><label>Tanggal Kembali</label><input type="date" name="tanggal_kembali" class="form-control" required></div>
        <button type="submit" name="sewa" class="btn btn-success">Pesan</button>
        <a href="mobil.php" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>