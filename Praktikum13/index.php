<?php
require 'koneksi.php';

//mengambil data dari tabel mahasiswa
$data = $pdo->query("SELECT * FROM mahasiswa ORDER BY id DESC");
$mahasiswa = $data->fetchAll(PDO::FETCH_ASSOC);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <a href="" class="btn-tambah">+ Tambah Mahasiswa</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nim</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
                foreach ($mahasiswa as $mhs) : ?>
                <tr>
                    <td><?php echo $no++ ?></td>
                    <td><?php echo $mhs['nim'] ?></td>
                    <td><?php echo $mhs['nama'] ?></td>
                    <td><?php echo $mhs['jurusan'] ?></td>
                    <td>
                        <a href="" class="btn-edit">Edit</a>
                        <a href="" class="btn-hapus">Hapus</a>
                    </td>
                </tr>
            <?php endforeach ?>


        </tbody>
    </table>
</body>
</html>