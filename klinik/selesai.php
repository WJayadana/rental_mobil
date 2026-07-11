<?php
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$id = $_GET['id'];
mysqli_query($conn, "UPDATE pendaftaran SET status='selesai' WHERE id=$id");
header('Location: daftar_pendaftaran.php');
?>
