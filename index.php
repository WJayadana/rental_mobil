<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$role = $_SESSION['role'];
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Rental Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Rental Mobil</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="mobil.php">Mobil</a></li>
                    <?php if ($role == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="tambah_mobil.php">Tambah Mobil</a></li>
                        <li class="nav-item"><a class="nav-link" href="daftar_sewa.php">Semua Sewa</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="daftar_sewa.php">Sewa Saya</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?= $username ?>)</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <h2>Selamat datang, <?= $username ?> (<?= $role ?>)</h2>
        <div class="row mt-3">
            <?php
            $jml_mobil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cars"))['total'];
            $jml_sewa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rentals"))['total'];
            ?>
            <div class="col-md-4">
                <div class="card text-white bg-primary"><div class="card-body"><h5>Jumlah Mobil</h5><h3><?= $jml_mobil ?></h3></div></div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success"><div class="card-body"><h5>Transaksi Sewa</h5><h3><?= $jml_sewa ?></h3></div></div>
            </div>
        </div>
    </div>
</body>
</html>