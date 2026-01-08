<?php
include 'config.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pasien WHERE id='$id'");
header("location:index.php");
?>