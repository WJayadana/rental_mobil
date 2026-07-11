<?php
include 'config.php';

$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='admin'");
if (mysqli_num_rows($cek) > 0) {
    die('Admin sudah ada, tidak perlu menjalankan file ini lagi.');
}

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
if (mysqli_query($conn, $sql)) {
    echo 'Admin berhasil dibuat! <br>Username: <b>admin</b><br>Password: <b>admin123</b><br>Silakan <a href="login.php">Login</a>.';
} else {
    echo 'Gagal membuat admin: ' . mysqli_error($conn);
}
?>
