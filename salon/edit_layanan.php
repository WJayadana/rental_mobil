<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header('Location: index.php'); exit; }
$id = $_GET['id'];
$layanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM layanan WHERE id=$id"));
if (isset($_POST['update'])) {
    $nama = $_POST['nama_layanan'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $durasi = $_POST['durasi'];
    mysqli_query($conn, "UPDATE layanan SET nama_layanan='$nama', kategori='$kategori', deskripsi='$deskripsi', harga='$harga', durasi='$durasi' WHERE id=$id");
    header('Location: layanan.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Layanan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Edit Layanan</h2>
    <form method="POST">
        <div class="mb-3"><input type="text" name="nama_layanan" class="form-control" value="<?= $layanan['nama_layanan'] ?>" required></div>
        <div class="mb-3"><input type="text" name="kategori" class="form-control" value="<?= $layanan['kategori'] ?>" required></div>
        <div class="mb-3"><textarea name="deskripsi" class="form-control" required><?= $layanan['deskripsi'] ?></textarea></div>
        <div class="mb-3"><input type="number" name="harga" class="form-control" value="<?= $layanan['harga'] ?>" required></div>
        <div class="mb-3"><input type="number" name="durasi" class="form-control" value="<?= $layanan['durasi'] ?>" required></div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="layanan.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>
