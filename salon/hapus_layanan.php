<?php
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header('Location: index.php'); exit; }
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM layanan WHERE id=$id");
header('Location: layanan.php');
?>
