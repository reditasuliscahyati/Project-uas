<?php 
$koneksi = mysqli_connect("localhost", "root", "", "db_pasien");

if (!$koneksi) {
    die("koneksi gagal: " . mysqli_connect_error());
}
?>