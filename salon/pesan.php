<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$layanan_id = $_GET['id'];
$layanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM layanan WHERE id=$layanan_id"));
if (isset($_POST['pesan'])) {
    $tanggal = $_POST['tanggal_booking'];
    $jam = $_POST['jam_booking'];
    $catatan = $_POST['catatan'];
    $user_id = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO pemesanan (user_id, layanan_id, tanggal_booking, jam_booking, total_harga, catatan) VALUES ($user_id, $layanan_id, '$tanggal', '$jam', {$layanan['harga']}, '$catatan')");
    header('Location: daftar_pemesanan.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Pesan Layanan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-3">Pesan: <?= $layanan['nama_layanan'] ?></h2>
                <p class="text-muted">Harga: Rp <?= number_format($layanan['harga'],0,',','.') ?></p>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Tanggal Booking</label><input type="date" name="tanggal_booking" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Jam Booking</label><input type="time" name="jam_booking" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Catatan</label><textarea name="catatan" class="form-control"></textarea></div>
                    <button type="submit" name="pesan" class="btn btn-danger">Pesan</button>
                    <a href="layanan.php" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
