<?php
require __DIR__ . '/../config/perpustakaan.php';

$uid = pengguna();
$id = angka(input($_GET, 'id'));
$error = '';
$kolom = [
    'kode' => ['Kode buku', 30],
    'judul' => ['Judul', 150],
    'penulis' => ['Penulis', 100],
    'genre' => ['Genre', 60],
];
$buku = array_fill_keys(array_keys($kolom), '') + ['eksemplar' => 1, 'tipe_sampul' => null];
if (isset($_GET['id'])) {
    $buku = query('SELECT kode, judul, penulis, genre, eksemplar, tipe_sampul
        FROM buku WHERE id = ? AND pengguna_id = ?', [$id ?: 0, $uid])->fetch();
    if (!$buku) {
        takDitemukan();
    }
}

if (post()) {
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $error = 'Ukuran kiriman melebihi batas PHP. Pilih gambar maksimal 1 MB.';
    } else {
        periksaCsrf();
        try {
            if ($id && input($_POST, 'aksi') === 'hapus') {
                query('DELETE FROM buku WHERE id = ? AND pengguna_id = ?', [$id, $uid]);
                berhasil('Buku dihapus.', 'pages/buku.php');
            }
            foreach ([...array_keys($kolom), 'eksemplar'] as $field) {
                $buku[$field] = input($_POST, $field);
            }
            foreach ($kolom as $field => [$label, $maks]) {
                if (!panjang($buku[$field], $maks)) {
                    throw new DomainException($label . ' harus diisi dengan 1–' . $maks . ' karakter.');
                }
            }
            $jumlah = angka($buku['eksemplar'], 0);
            if ($jumlah === false || $jumlah > 10000) {
                throw new DomainException('Jumlah eksemplar harus bilangan bulat antara 0 dan 10.000.');
            }
            [$isi, $mime] = bacaSampul();
            $args = [$buku['kode'], $buku['judul'], $buku['penulis'], $buku['genre'], $jumlah];
            if ($id) {
                transaksi(function () use ($id, $uid, $jumlah, $args, $isi, $mime) {
                    kunciBuku($id, $uid);
                    if (jumlahAktif($id, $uid) > $jumlah) {
                        throw new DomainException('Jumlah eksemplar tidak boleh di bawah jumlah yang sedang dipinjam.');
                    }
                    $sql = 'UPDATE buku SET kode = ?, judul = ?, penulis = ?, genre = ?, eksemplar = ?';
                    if ($isi !== null || input($_POST, 'hapus_sampul') === '1') {
                        $sql .= ', sampul = ?, tipe_sampul = ?';
                        array_push($args, $isi, $mime);
                    }
                    query($sql . ' WHERE id = ? AND pengguna_id = ?', [...$args, $id, $uid]);
                });
                berhasil('Buku diperbarui.', 'pages/buku.php');
            }
            query('INSERT INTO buku (kode, judul, penulis, genre, eksemplar, pengguna_id, sampul, tipe_sampul)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)', [...$args, $uid, $isi, $mime]);
            berhasil('Buku ditambahkan.', 'pages/buku.php');
        } catch (DomainException $exception) {
            $error = $exception->getMessage();
        } catch (PDOException $exception) {
            $error = match ((int) ($exception->errorInfo[1] ?? 0)) {
                1062 => 'Kode buku sudah digunakan.',
                1451 => 'Buku ini memiliki riwayat peminjaman dan tidak bisa dihapus.',
                default => throw $exception,
            };
        }
    }
}
$judul = $id ? 'Edit buku' : 'Tambah buku';
awal($judul, 'buku', $error);
?>
<div class="judul"><h1><?= e($judul) ?></h1><a href="buku.php">Kembali ke katalog</a></div>
<section class="panel" aria-label="Formulir buku">
    <form method="post" enctype="multipart/form-data" class="form">
        <?= csrf() ?>
        <div class="bidang">
            <?php foreach ($kolom as $field => [$label, $maks]): ?>
                <label><?= e($label) ?><input name="<?= e($field) ?>" value="<?= e($buku[$field]) ?>" maxlength="<?= e($maks) ?>" required></label>
            <?php endforeach; ?>
            <label>Jumlah eksemplar<input type="number" name="eksemplar" min="0" max="10000" value="<?= e($buku['eksemplar']) ?>" required></label>
            <label>Sampul buku<input type="file" name="sampul" accept=".jpg,.jpeg,.png,.webp">
                <small>JPG, PNG, atau WebP. Maksimal 1 MB.</small></label>
        </div>
        <?php if ($buku['tipe_sampul']): ?>
            <img class="sampul" src="sampul.php?id=<?= e($id) ?>" alt="Sampul saat ini">
            <label class="aksi"><input type="checkbox" name="hapus_sampul" value="1"> Hapus sampul saat ini</label>
        <?php endif; ?>
        <div><button class="<?= $id ? 'tombol-edit' : 'tombol-tambah' ?>">Simpan buku</button></div>
    </form>
    <?php if ($id): ?>
        <details class="hapus">
            <summary>Hapus buku</summary>
            <p>Buku hanya bisa dihapus jika belum pernah dipinjam.</p>
            <form method="post"><?= csrf() ?><button name="aksi" value="hapus" class="bahaya">Ya, hapus buku</button></form>
        </details>
    <?php endif; ?>
</section>
<?php akhir(); ?>
