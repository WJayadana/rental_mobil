<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$role = $_SESSION['role'];
if ($role == 'admin') {
    $rentals = mysqli_query($conn, "SELECT rentals.*, users.username, cars.merk, cars.model FROM rentals JOIN users ON rentals.user_id = users.id JOIN cars ON rentals.car_id = cars.id");
} else {
    $user_id = $_SESSION['user_id'];
    $rentals = mysqli_query($conn, "SELECT rentals.*, cars.merk, cars.model FROM rentals JOIN cars ON rentals.car_id = cars.id WHERE rentals.user_id = $user_id");
}
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Sewa</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Daftar Transaksi</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
    <table class="table table-bordered">
        <tr>
            <?php if ($role == 'admin'): ?><th>Pelanggan</th><?php endif; ?>
            <th>Mobil</th><th>Tgl Sewa</th><th>Tgl Kembali</th><th>Total</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($rentals)): ?>
        <tr>
            <?php if ($role == 'admin'): ?><td><?= $row['username'] ?></td><?php endif; ?>
            <td><?= $row['merk'].' '.$row['model'] ?></td>
            <td><?= $row['tanggal_sewa'] ?></td><td><?= $row['tanggal_kembali'] ?></td>
            <td>Rp <?= number_format($row['total_harga'],0,',','.') ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if ($row['status'] == 'dipesan'): ?>
                    <a href="kembali.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm" onclick="return confirm('Proses pengembalian?')">Kembalikan</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>