<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$role = $_SESSION['role'];
if ($role == 'admin') {
    $pemesanan = mysqli_query($conn, "SELECT pemesanan.*, users.username, layanan.nama_layanan FROM pemesanan JOIN users ON pemesanan.user_id = users.id JOIN layanan ON pemesanan.layanan_id = layanan.id");
} else {
    $user_id = $_SESSION['user_id'];
    $pemesanan = mysqli_query($conn, "SELECT pemesanan.*, layanan.nama_layanan FROM pemesanan JOIN layanan ON pemesanan.layanan_id = layanan.id WHERE pemesanan.user_id = $user_id");
}
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Pemesanan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Daftar Pemesanan</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
    <table class="table table-bordered">
        <tr>
            <?php if ($role == 'admin'): ?><th>Pelanggan</th><?php endif; ?>
            <th>Layanan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($pemesanan)): ?>
        <tr>
            <?php if ($role == 'admin'): ?><td><?= $row['username'] ?></td><?php endif; ?>
            <td><?= $row['nama_layanan'] ?></td>
            <td><?= $row['tanggal_booking'] ?></td><td><?= $row['jam_booking'] ?></td>
            <td>Rp <?= number_format($row['total_harga'],0,',','.') ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if ($row['status'] == 'dipesan'): ?>
                    <a href="selesai.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm" onclick="return confirm('Proses selesai?')">Selesai</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
