<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pasien</title>
</head>
<body>
    <h2>Edit Data Pasien</h2>
    <form method="post" action="">
        <input type="text" name="nama" value="<?= $d['nama']; ?>" required><br><br>
        <input type="number" name="usia" value="<?= $d['usia']; ?>" required><br><br>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki" <?= $d['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
            <option value="Perempuan" <?= $d['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
        </select><br><br>
        <input type="text" name="no_hp" value="<?= $d['no_hp']; ?>" required><br><br>
        <textarea name="alamat"><?= $d['alamat']; ?></textarea><br><br>
        <input type="submit" name="submit" value="Update">
    </form>
    <br><a href="index.php">Kembali</a>

    <?php
    if (isset($_POST['submit'])) {
        mysqli_query($koneksi, "UPDATE pasien SET 
            nama='$_POST[nama]',
            usia='$_POST[usia]',
            jenis_kelamin='$_POST[jk]',
            no_hp='$_POST[nohp]',
            alamat='$_POST[alamat]' 
            WHERE id='$id'");
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    }
    ?>
</body>
</html>