<?php
include 'config.php';
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'pasien';
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registrasi berhasil, silakan login'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Username sudah ada');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="mb-3 fw-bold text-center text-primary">Register Klinik</h2>
                        <form method="POST">
                            <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
                            <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                            <button type="submit" name="register" class="btn btn-outline-primary w-100">Daftar</button>
                            <div class="text-center mt-3"><a href="login.php" class="text-decoration-none">Sudah punya akun? Login</a></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
