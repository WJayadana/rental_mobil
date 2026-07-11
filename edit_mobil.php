<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header('Location: index.php'); exit; }
$id = $_GET['id'];
$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id=$id"));
if (isset($_POST['update'])) {
    $merk = $_POST['merk'];
    $model = $_POST['model'];
    $tahun = $_POST['tahun'];
    $plat = $_POST['plat_nomor'];
    $harga = $_POST['harga_sewa'];
    mysqli_query($conn, "UPDATE cars SET merk='$merk', model='$model', tahun='$tahun', plat_nomor='$plat', harga_sewa='$harga' WHERE id=$id");
    header('Location: mobil.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Mobil</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-4">
    <h2>Edit Mobil</h2>
    <form method="POST">
        <div class="mb-3"><input type="text" name="merk" class="form-control" value="<?= $car['merk'] ?>" required></div>
        <div class="mb-3"><input type="text" name="model" class="form-control" value="<?= $car['model'] ?>" required></div>
        <div class="mb-3"><input type="number" name="tahun" class="form-control" value="<?= $car['tahun'] ?>" required></div>
        <div class="mb-3"><input type="text" name="plat_nomor" class="form-control" value="<?= $car['plat_nomor'] ?>" required></div>
        <div class="mb-3"><input type="number" name="harga_sewa" class="form-control" value="<?= $car['harga_sewa'] ?>" required></div>
        <button type="submit" name="update" class="btn btn-warning">Update</button>
        <a href="mobil.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>