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
    <title>Dashboard Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); }
        .hero-card { background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: linear-gradient(90deg, #1d4ed8, #2563eb);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Klinik Sehat</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dokter.php">Dokter</a></li>
                    <?php if ($role == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="tambah_dokter.php">Tambah Dokter</a></li>
                        <li class="nav-item"><a class="nav-link" href="daftar_pendaftaran.php">Semua Pendaftaran</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="daftar_pendaftaran.php">Pendaftaran Saya</a></li>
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
                <p class="mb-0">Pantau dokter dan pendaftaran pasien dengan lebih praktis.</p>
            </div>
        </div>
        <div class="row mt-3">
            <?php
            $jml_dokter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM dokter"))['total'];
            $jml_pendaftaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pendaftaran"))['total'];
            ?>
            <div class="col-md-4 mb-3">
                <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #8b5cf6, #6366f1);"><div class="card-body"><h5>Jumlah Dokter</h5><h3><?= $jml_dokter ?></h3></div></div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #06b6d4, #0f766e);"><div class="card-body"><h5>Jumlah Pendaftaran</h5><h3><?= $jml_pendaftaran ?></h3></div></div>
            </div>
        </div>
    </div>
</body>
</html>
