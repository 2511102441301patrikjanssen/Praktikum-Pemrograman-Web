<?php
require __DIR__ . '/../config/aplikasi.php';

$uid = pengguna();
$id = angka(input($_GET, 'id')) ?: 0;
$data = query('SELECT sampul, tipe_sampul FROM buku WHERE id = ? AND pengguna_id = ?', [$id, $uid])->fetch();
if (!$data || !$data['tipe_sampul']) {
    takDitemukan();
}
header('Content-Type: ' . $data['tipe_sampul']);
echo $data['sampul'];
