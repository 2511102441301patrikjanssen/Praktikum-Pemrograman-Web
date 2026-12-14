<?php
require __DIR__ . '/../config/perpustakaan.php';

$uid = pengguna();
$ringkasan = query('SELECT
    (SELECT COUNT(*) FROM buku WHERE pengguna_id = ?) AS buku,
    (SELECT COUNT(*) FROM anggota WHERE pengguna_id = ?) AS anggota,
    COUNT(*) AS dipinjam,
    COUNT(CASE WHEN jatuh_tempo < CURRENT_DATE THEN 1 END) AS terlambat
    FROM peminjaman WHERE pengguna_id = ? AND dikembalikan IS NULL', [$uid, $uid, $uid])->fetch();
$daftar = query('SELECT b.judul, a.nama, p.jatuh_tempo, p.jatuh_tempo < CURRENT_DATE AS terlambat
    FROM peminjaman p JOIN buku b ON b.id = p.buku_id JOIN anggota a ON a.id = p.anggota_id
    WHERE p.pengguna_id = ? AND p.dikembalikan IS NULL ORDER BY p.jatuh_tempo, p.id LIMIT 8', [$uid])->fetchAll();
awal('Ringkasan', 'dashboard');
?>
<section class="sambutan">
    <div><p>Perpustakaan sederhana</p><h1>Halo, <?= e($_SESSION['username']) ?></h1></div>
    <a class="tombol" href="peminjaman.php">Catat peminjaman</a>
</section>
<section class="metrik" aria-label="Ringkasan perpustakaan">
    <?php foreach (['buku' => 'Judul buku', 'anggota' => 'Anggota', 'dipinjam' => 'Sedang dipinjam', 'terlambat' => 'Terlambat'] as $key => $label): ?>
        <div class="panel"><span><?= e($label) ?></span><strong><?= e($ringkasan[$key]) ?></strong></div>
    <?php endforeach; ?>
</section>
<section class="panel">
    <div class="judul"><h2>Jatuh tempo terdekat</h2><a href="peminjaman.php?status=aktif">Lihat peminjaman aktif</a></div>
    <?php if (!$daftar): ?><p class="redup">Belum ada buku yang sedang dipinjam.</p><?php else: ?>
        <ul class="daftar">
            <?php foreach ($daftar as $data): ?>
                <li><div><strong><?= e($data['judul']) ?></strong><small><?= e($data['nama']) ?></small></div>
                    <span class="status <?= $data['terlambat'] ? 'habis' : 'menipis' ?>"><?= e($data['jatuh_tempo']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php akhir(); ?>
