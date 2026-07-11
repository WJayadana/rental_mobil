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
    <title>Dashboard Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 100%); }
        .hero-card { background: linear-gradient(135deg, #be185d 0%, #ec4899 100%); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: linear-gradient(90deg, #831843, #be185d);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Salon Beauty</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li>
                    <?php if ($role == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="tambah_layanan.php">Tambah Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="daftar_pemesanan.php">Semua Pesanan</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="daftar_pemesanan.php">Pesanan Saya</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?= $username ?>)</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-4">
        <div class="card shadow-sm border-0 hero-card text-white mb-4">
            <div class="card-body p-4">
                <h2 class="fw-bold">Selamat datang, <?= $username ?> (<?= $role ?>)</h2>
                <p class="mb-0">Kelola layanan salon Anda dengan tampilan yang lebih nyaman.</p>
            </div>
        </div>
        <div class="row mt-3">
            <?php
            $jml_layanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM layanan"))['total'];
            $jml_pemesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemesanan"))['total'];
            ?>
            <div class="col-md-4 mb-3">
                <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #8b5cf6, #6366f1);"><div class="card-body"><h5>Jumlah Layanan</h5><h3><?= $jml_layanan ?></h3></div></div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #14b8a6, #0f766e);"><div class="card-body"><h5>Jumlah Pesanan</h5><h3><?= $jml_pemesanan ?></h3></div></div>
            </div>
        </div>
    </div>
</body>
</html>
