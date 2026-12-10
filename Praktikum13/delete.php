<?php
require 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if($id && $id > 0){
        $sql = "DELETE FROM mahasiswa WHERE id = :id LIMIT 1";
        $data = $pdo->prepare($sql);
        $data->execute(['id' => $id]);
    }
}

header("Location: index.php");
exit;
?>