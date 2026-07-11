<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header('Location: index.php'); exit; }

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_layanan'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $durasi = $_POST['durasi'];

    $query = "INSERT INTO layanan (nama_layanan, kategori, deskripsi, harga, durasi) VALUES ('$nama', '$kategori', '$deskripsi', '$harga', '$durasi')";
    if (mysqli_query($conn, $query)) {
        header('Location: layanan.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Tambah Layanan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Tambah Layanan</h2>
    <form method="POST">
        <div class="mb-3"><input type="text" name="nama_layanan" class="form-control" placeholder="Nama Layanan" required></div>
        <div class="mb-3"><input type="text" name="kategori" class="form-control" placeholder="Kategori" required></div>
        <div class="mb-3"><textarea name="deskripsi" class="form-control" placeholder="Deskripsi" required></textarea></div>
        <div class="mb-3"><input type="number" name="harga" class="form-control" placeholder="Harga" required></div>
        <div class="mb-3"><input type="number" name="durasi" class="form-control" placeholder="Durasi (menit)" required></div>
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        <a href="layanan.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>
