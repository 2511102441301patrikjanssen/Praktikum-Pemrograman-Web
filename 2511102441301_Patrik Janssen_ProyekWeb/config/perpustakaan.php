<?php
declare(strict_types=1);

require_once __DIR__ . '/aplikasi.php';
require_once __DIR__ . '/tampilan.php';

function kunciBuku(int $id, int $uid): array
{
    $buku = query('SELECT eksemplar FROM buku WHERE id = ? AND pengguna_id = ? FOR UPDATE', [$id, $uid])->fetch();
    if (!$buku) {
        throw new DomainException('Buku tidak tersedia.');
    }
    return $buku;
}

function jumlahAktif(int $id, int $uid): int
{
    return (int) query('SELECT COUNT(*) FROM peminjaman WHERE pengguna_id = ? AND buku_id = ? AND dikembalikan IS NULL',
        [$uid, $id])->fetchColumn();
}

function transaksi(callable $operasi): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $operasi();
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function bacaSampul(): array
{
    $file = $_FILES['sampul'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] < 1 || $file['size'] > 1048576
        || !is_uploaded_file($file['tmp_name'])) {
        throw new DomainException('Unggahan gagal. Pilih gambar maksimal 1 MB.');
    }
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $jenis = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $gambar = @getimagesize($file['tmp_name']);
    if (!$gambar || ($jenis[$ekstensi] ?? null) !== $mime || $gambar['mime'] !== $mime) {
        throw new DomainException('Sampul harus berupa JPG, PNG, atau WebP yang valid.');
    }
    $isi = file_get_contents($file['tmp_name']);
    if ($isi === false) {
        throw new DomainException('Sampul tidak bisa dibaca. Coba unggah ulang.');
    }
    return [$isi, $mime];
}
