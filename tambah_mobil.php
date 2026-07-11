<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { 
    header('Location: index.php'); 
    exit; 
}

$error = '';
if (isset($_POST['tambah'])) {
    $merk = $_POST['merk'];
    $model = $_POST['model'];
    $tahun = $_POST['tahun'];
    $plat = $_POST['plat_nomor'];
    $harga = $_POST['harga_sewa'];

    // Validasi tahun: harus integer, 4 digit, antara 1901 - 2155
    if (!is_numeric($tahun) || strlen($tahun) != 4 || $tahun < 1901 || $tahun > 2155) {
        $error = 'Tahun tidak valid. Masukkan tahun antara 1901 - 2155.';
    } else {
        // Jalankan query
        $query = "INSERT INTO cars (merk, model, tahun, plat_nomor, harga_sewa) 
                  VALUES ('$merk', '$model', '$tahun', '$plat', '$harga')";
        if (mysqli_query($conn, $query)) {
            header('Location: mobil.php');
            exit;
        } else {
            $error = 'Gagal menambahkan data: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Tambah Mobil</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="merk" class="form-control" placeholder="Merk" required>
        </div>
        <div class="mb-3">
            <input type="text" name="model" class="form-control" placeholder="Model" required>
        </div>
        <div class="mb-3">
            <!-- Batasi input: min 1901 max 2155, length max 4 -->
            <input type="number" name="tahun" class="form-control" 
                   placeholder="Tahun (contoh: 2020)" 
                   min="1901" max="2155" maxlength="4" required>
            <small class="text-muted">Masukkan tahun antara 1901 - 2155</small>
        </div>
        <div class="mb-3">
            <input type="text" name="plat_nomor" class="form-control" placeholder="Plat Nomor" required>
        </div>
        <div class="mb-3">
            <input type="number" name="harga_sewa" class="form-control" placeholder="Harga Sewa per Hari" required>
        </div>
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
        <a href="mobil.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>