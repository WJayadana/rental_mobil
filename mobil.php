<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$cars = mysqli_query($conn, "SELECT * FROM cars");
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Mobil</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Daftar Mobil</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
    <table class="table table-bordered">
        <tr><th>Merk</th><th>Model</th><th>Tahun</th><th>Plat</th><th>Harga/hari</th><th>Status</th><th>Aksi</th></tr>
        <?php while ($row = mysqli_fetch_assoc($cars)): ?>
        <tr>
            <td><?= $row['merk'] ?></td><td><?= $row['model'] ?></td><td><?= $row['tahun'] ?></td>
            <td><?= $row['plat_nomor'] ?></td><td>Rp <?= number_format($row['harga_sewa'],0,',','.') ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="edit_mobil.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus_mobil.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                <?php else: ?>
                    <?php if ($row['status'] == 'tersedia'): ?>
                        <a href="sewa.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Sewa</a>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>Disewa</button>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>