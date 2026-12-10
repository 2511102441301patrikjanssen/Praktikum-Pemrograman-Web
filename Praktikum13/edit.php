<?php
require 'koneksi.php';

$id = $_GET['id'] ?? '';

$data = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = :id");
$data->execute(['id' => $id]);
$mhs = $data->fetch(PDO::FETCH_ASSOC);

if(!$mhs){
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = "UPDATE mahasiswa SET nim = :nim, nama = :nama, jurusan = :jurusan WHERE id = :id";
    $data = $pdo->prepare($sql);
    $data->execute([
        'nim' => $nim,
        'nama' => $nama,
        'jurusan' => $jurusan,
        'id' => $id
    ]);

    header("Location: index.php");
    exit;
}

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
    <h1>Edit Data Mahasiswa</h1>
    <form action="" method="post">
        <label for="nim">NIM : </label>
        <input type="text" name="nim" value="<?= htmlspecialchars($mhs['nim']) ?>" required>

        <label for="nama">Nama : </label>
        <input type="text" name="nama" value="<?= htmlspecialchars($mhs['nama']) ?>" required>

        <label for="jurusan">Jurusan : </label>
        <input type="text" name="jurusan" value="<?= htmlspecialchars($mhs['jurusan']) ?>" required>

        <button type="submit">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>