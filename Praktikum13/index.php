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
    <a href="create.php" class="btn-tambah">+ Tambah Mahasiswa</a>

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
                    <td><?php echo htmlspecialchars($mhs['nim']) ?></td>
                    <td><?php echo htmlspecialchars($mhs['nama']) ?></td>
                    <td><?php echo htmlspecialchars($mhs['jurusan']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $mhs['id'] ?>" class="btn-edit">Edit</a>

                        <form action="delete.php" method="post" style="display: inline;">
                            <input type="hidden" name="id" value="<?= $mhs['id'] ?>">
                            <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>

        </tbody>
    </table>
</body>
</html>