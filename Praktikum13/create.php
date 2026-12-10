<?php
require 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $sql = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (:nim, :nama, :jurusan)";
    $data = $pdo->prepare($sql);
    $data->execute(['nim' => $nim, 'nama' => $nama, 'jurusan' => $jurusan]);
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
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>
    <form action="" method="post">
    <label for="nim">NIM : </label>
    <input type="text" name="nim">

    <label for="nama">Nama : </label>
    <input type="text" name="nama">

    <label for="jurusan">Jurusan : </label>
    <input type="text" name="jurusan">

    <button type="submit">Simpan</button>
    </form>
</body>
</html>