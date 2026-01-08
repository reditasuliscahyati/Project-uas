<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien</title>
</head>
<body>
    <h2>Tambah Data Pasien</h2>
    <form method="post" action="">
        <input type="text" name="nama" placeholder="Nama" required><br><br>
        <input type="number" name="usia" placeholder="Usia" required><br><br>
        <select name="jenis_kelamin" required>
            <option value="">Pilih Jenis Kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>
        <input type="text" name="no_hp" placeholder="No HP" required><br><br>
        <textarea name="alamat" placeholder="Alamat" required></textarea><br><br>
        <input type="submit" name="submit" value="Simpan">
    </form>
    <br><a href="index.php">Kembali</a>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $usia = $_POST['usia'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $no_hp = $_POST['no_hp'];
        $alamat = $_POST['alamat'];

        mysqli_query($koneksi, "INSERT INTO pasien VALUES('', '$nama', '$usia', '$jenis_kelamin', '$no_hp', '$alamat')");
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    }
    ?>
</body>
</html>