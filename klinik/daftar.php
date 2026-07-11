<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$dokter_id = $_GET['id'];
$dokter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM dokter WHERE id=$dokter_id"));

if (isset($_POST['daftar'])) {
    $user_id = $_SESSION['user_id'];
    $nama_pasien = $_POST['nama_pasien'];
    $keluhan = $_POST['keluhan'];
    $tanggal = $_POST['tanggal_daftar'];

    $antrian_result = mysqli_query($conn, "SELECT MAX(nomor_antrian) AS last_no FROM pendaftaran WHERE tanggal_daftar='$tanggal'");
    $antrian_data = mysqli_fetch_assoc($antrian_result);
    $nomor_antrian = ($antrian_data['last_no'] ? $antrian_data['last_no'] + 1 : 1);

    mysqli_query($conn, "INSERT INTO pendaftaran (user_id, dokter_id, nama_pasien, keluhan, tanggal_daftar, nomor_antrian) VALUES ($user_id, $dokter_id, '$nama_pasien', '$keluhan', '$tanggal', '$nomor_antrian')");
    header('Location: daftar_pendaftaran.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Daftar ke Dokter</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <div class="container py-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-3">Daftar ke Dokter: <?= $dokter['nama_dokter'] ?></h2>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Nama Pasien</label><input type="text" name="nama_pasien" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Keluhan</label><textarea name="keluhan" class="form-control" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Tanggal Daftar</label><input type="date" name="tanggal_daftar" class="form-control" required></div>
                    <button type="submit" name="daftar" class="btn btn-success">Daftar</button>
                    <a href="dokter.php" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
