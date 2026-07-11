<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header('Location: index.php'); exit; }
$id = $_GET['id'];
$dokter = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM dokter WHERE id=$id"));
if (isset($_POST['update'])) {
    $nama = $_POST['nama_dokter'];
    $spesialis = $_POST['spesialisasi'];
    $no_hp = $_POST['no_hp'];
    $jadwal = $_POST['jadwal_praktek'];
    mysqli_query($conn, "UPDATE dokter SET nama_dokter='$nama', spesialisasi='$spesialis', no_hp='$no_hp', jadwal_praktek='$jadwal' WHERE id=$id");
    header('Location: dokter.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Dokter</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Edit Dokter</h2>
    <form method="POST">
        <div class="mb-3"><input type="text" name="nama_dokter" class="form-control" value="<?= $dokter['nama_dokter'] ?>" required></div>
        <div class="mb-3"><input type="text" name="spesialisasi" class="form-control" value="<?= $dokter['spesialisasi'] ?>" required></div>
        <div class="mb-3"><input type="text" name="no_hp" class="form-control" value="<?= $dokter['no_hp'] ?>" required></div>
        <div class="mb-3"><textarea name="jadwal_praktek" class="form-control" required><?= $dokter['jadwal_praktek'] ?></textarea></div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="dokter.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>
