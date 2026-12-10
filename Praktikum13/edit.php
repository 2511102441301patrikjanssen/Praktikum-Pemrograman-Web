<?php
require 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])){
    $id = $_POST['id'];

    $sql = "DELETE FROM mahasiswa WHERE id = :id";
    $data = $pdo->prepare($sql);
    $data->execute(['id' => $id]);
}

header("Location: index.php");
exit;

?>