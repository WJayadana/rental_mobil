<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header('Location: index.php'); exit; }

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialisasi'];
    $no_hp = $_POST['no_hp'];
    $jadwal = $_POST['jadwal_praktek'];

    $query = "INSERT INTO dokter (nama_dokter, spesialisasi, no_hp, jadwal_praktek) VALUES ('$nama', '$spesialis', '$no_hp', '$jadwal')";
    if (mysqli_query($conn, $query)) {
        header('Location: dokter.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Dokter</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Tambah Dokter</h2>
    <form method="POST">
        <div class="mb-3"><input type="text" name="nama_dokter" class="form-control" placeholder="Nama Dokter" required></div>
        <div class="mb-3"><input type="text" name="spesialisasi" class="form-control" placeholder="Spesialisasi" required></div>
        <div class="mb-3"><input type="text" name="no_hp" class="form-control" placeholder="No. HP" required></div>
        <div class="mb-3"><textarea name="jadwal_praktek" class="form-control" placeholder="Jadwal Praktek" required></textarea></div>
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        <a href="dokter.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>
