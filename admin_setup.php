<?php
include 'config.php';

// Cek apakah admin sudah ada
$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='admin'");
if (mysqli_num_rows($cek) > 0) {
    die("Admin sudah ada, tidak perlu menjalankan file ini lagi.");
}

// Insert admin dengan password 'admin123' (hash bcrypt)
$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$role = 'admin';

$sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
if (mysqli_query($conn, $sql)) {
    echo "Admin berhasil dibuat! <br>Username: <b>admin</b><br>Password: <b>admin123</b><br>Silakan <a href='login.php'>Login</a>.<br><br><span style='color:red'>HAPUS FILE ini (admin_setup.php) demi keamanan.</span>";
} else {
    echo "Gagal membuat admin: " . mysqli_error($conn);
}
?>