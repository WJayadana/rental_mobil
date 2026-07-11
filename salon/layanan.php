<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$layanan = mysqli_query($conn, "SELECT * FROM layanan");
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Layanan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="fw-bold mb-3">Daftar Layanan</h2>
                <a href="index.php" class="btn btn-outline-secondary mb-3">Kembali</a>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Durasi</th><th>Status</th><th>Aksi</th></tr>
                        <?php while ($row = mysqli_fetch_assoc($layanan)): ?>
                        <tr>
                            <td><?= $row['nama_layanan'] ?></td><td><?= $row['kategori'] ?></td>
                            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td><td><?= $row['durasi'] ?> menit</td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <a href="edit_layanan.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="hapus_layanan.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                <?php else: ?>
                                    <?php if ($row['status'] == 'tersedia'): ?>
                                        <a href="pesan.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Pesan</a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled>Tidak Tersedia</button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
