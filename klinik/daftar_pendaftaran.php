<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$role = $_SESSION['role'];
if ($role == 'admin') {
    $pendaftaran = mysqli_query($conn, "SELECT pendaftaran.*, users.username, dokter.nama_dokter FROM pendaftaran JOIN users ON pendaftaran.user_id = users.id JOIN dokter ON pendaftaran.dokter_id = dokter.id");
} else {
    $user_id = $_SESSION['user_id'];
    $pendaftaran = mysqli_query($conn, "SELECT pendaftaran.*, dokter.nama_dokter FROM pendaftaran JOIN dokter ON pendaftaran.dokter_id = dokter.id WHERE pendaftaran.user_id = $user_id");
}
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Pendaftaran</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Daftar Pendaftaran</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>
    <table class="table table-bordered">
        <tr>
            <?php if ($role == 'admin'): ?><th>Pasien</th><?php endif; ?>
            <th>Dokter</th><th>Nama Pasien</th><th>Keluhan</th><th>Tanggal</th><th>Antrian</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($pendaftaran)): ?>
        <tr>
            <?php if ($role == 'admin'): ?><td><?= $row['username'] ?></td><?php endif; ?>
            <td><?= $row['nama_dokter'] ?></td>
            <td><?= $row['nama_pasien'] ?></td><td><?= $row['keluhan'] ?></td>
            <td><?= $row['tanggal_daftar'] ?></td><td><?= $row['nomor_antrian'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if ($row['status'] == 'menunggu'): ?>
                    <a href="selesai.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm" onclick="return confirm('Proses selesai?')">Selesai</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
