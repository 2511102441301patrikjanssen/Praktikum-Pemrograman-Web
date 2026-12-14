<?php
require __DIR__ . '/../config/perpustakaan.php';

$uid = pengguna();
$cari = mb_substr(input($_GET, 'cari'), 0, 150);
$genre = mb_substr(input($_GET, 'genre'), 0, 60);
$genreList = query('SELECT DISTINCT genre FROM buku WHERE pengguna_id = ? ORDER BY genre', [$uid])->fetchAll(PDO::FETCH_COLUMN);
$sql = 'SELECT b.id, b.kode, b.judul, b.penulis, b.genre, b.eksemplar, b.tipe_sampul,
    b.eksemplar - (SELECT COUNT(*) FROM peminjaman p WHERE p.pengguna_id = b.pengguna_id
        AND p.buku_id = b.id AND p.dikembalikan IS NULL) AS tersedia
    FROM buku b WHERE b.pengguna_id = ?';
$args = [$uid];
if ($cari !== '') {
    $sql .= ' AND (b.judul LIKE ? OR b.penulis LIKE ? OR b.kode LIKE ?)';
    $kata = '%' . $cari . '%';
    array_push($args, $kata, $kata, $kata);
}
if ($genre !== '') {
    $sql .= ' AND b.genre = ?';
    $args[] = $genre;
}
$daftar = query($sql . ' ORDER BY b.judul, b.id', $args)->fetchAll();
awal('Katalog buku', 'buku');
?>
<div class="judul"><h1>Katalog buku</h1><a class="tombol tombol-tambah" href="form-buku.php">Tambah buku</a></div>
<section class="panel">
    <form class="filter" method="get">
        <label>Cari judul, penulis, atau kode<input name="cari" value="<?= e($cari) ?>" maxlength="150"></label>
        <label>Genre<select name="genre"><option value="">Semua genre</option>
            <?php foreach ($genreList as $nama): ?>
                <option <?= $genre === $nama ? 'selected' : '' ?>><?= e($nama) ?></option>
            <?php endforeach; ?>
        </select></label>
        <button>Terapkan</button>
        <?php if ($cari !== '' || $genre !== ''): ?><a href="buku.php">Reset</a><?php endif; ?>
    </form>
</section>
<section class="panel">
    <h2>Daftar buku</h2>
    <?php if (!$daftar): ?><p class="redup">Tidak ada buku yang cocok.</p><?php else: ?>
    <div class="gulir" tabindex="0" role="region" aria-label="Daftar buku">
        <table>
            <thead><tr><th>Buku</th><th>Genre</th><th>Tersedia</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($daftar as $buku): ?>
                <tr>
                    <td><div class="identitas">
                        <?php if ($buku['tipe_sampul']): ?><img class="sampul" src="sampul.php?id=<?= e($buku['id']) ?>" alt="" loading="lazy"><?php endif; ?>
                        <div><strong><?= e($buku['judul']) ?></strong><small><?= e($buku['penulis']) ?> · <?= e($buku['kode']) ?></small></div>
                    </div></td>
                    <td><?= e($buku['genre']) ?></td>
                    <td><span class="status <?= $buku['tersedia'] > 0 ? 'tersedia' : 'habis' ?>">
                        <?= e($buku['tersedia']) ?> dari <?= e($buku['eksemplar']) ?></span></td>
                    <td><div class="aksi">
                        <a class="tombol kecil tombol-edit" href="form-buku.php?id=<?= e($buku['id']) ?>">Edit</a>
                        <?php if ($buku['tersedia'] > 0): ?><a href="peminjaman.php?buku=<?= e($buku['id']) ?>">Pinjamkan</a><?php endif; ?>
                    </div></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
<?php akhir(); ?>
