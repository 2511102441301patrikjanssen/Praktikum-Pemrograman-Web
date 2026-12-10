<?php

// variabel scope
$x = 10;

function tampil(){
    global $x;
    return $x;
}

// variabel super global => array asosiatif
$_GET['nama'] = "Patrik";

var_dump($x);
var_dump($_GET);
var_dump($_POST);
var_dump($_REQUEST);
var_dump($_SERVER);

// membuat data
$mahasiswa = [
    [
        'id' => 1,
        'nama' => $_POST['nama'] ?? 'Patrik',
        'nim' => '2511102441301',
        'nilai' => 100
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Mahasiswa</h1>
    <a href="create.php">Tambah Data Mahasiswa</a>
    <table>
        <thead>
            <th>No</th>
            <th>Nama</th>
        </thead>
        <tbody>
            <?php foreach ($mahasiswa as $mhs) : ?>
            <tr>
                <td><?php echo $mhs['id']; ?></td>
                <td><a href="mahasiswa.php?nama=<?php echo urlencode($mhs['nama']); ?>&nim=<?php echo $mhs['nim']; ?>&nilai=<?php echo $mhs['nilai']; ?>"><?php echo htmlspecialchars($mhs['nama']); ?></a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>