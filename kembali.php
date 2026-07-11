<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = $_GET['id'];
$rental = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM rentals WHERE id=$id"));
if ($rental) {
    mysqli_query($conn, "UPDATE rentals SET status='selesai' WHERE id=$id");
    mysqli_query($conn, "UPDATE cars SET status='tersedia' WHERE id=".$rental['car_id']);
}
header('Location: daftar_sewa.php');
?>