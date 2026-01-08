<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Pasien</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
        table { margin: auto; border-collapse: collapse; width: 90%; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background-color: #fde1eaff; }
        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            color: white;
            cursor: pointer;
        }
        .btn-update { background-color: #4a4a4a; }
        .btn-delete { background-color: #ff6b81; }
        .btn-tambah { background-color: #ff6b81; margin-top: 20px; }
        a { color: white; text-decoration: none; }
    </style>
</head>
<body>
    <h2>CRUD DAFTAR PASIEN</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Usia</th>
            <th>Jenis Kelamin</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM pasien");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['usia']; ?></td>
            <td><?= $d['jenis_kelamin']; ?></td>
            <td><?= $d['no_hp']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td>
                <button class="btn btn-update"><a href="edit.php?id=<?= $d['id']; ?>">Update</a></button>
                <button class="btn btn-delete"><a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a></button>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <button class="btn btn-tambah"><a href="tambah.php">Tambah Data</a></button>
</body>
</html>