<?php
require __DIR__ . '/../config/perpustakaan.php';

$uid = pengguna();
$error = '';
$bukuId = angka(input($_GET, 'buku'));
$anggotaId = false;
if (post()) {
    periksaCsrf();
    try {
        if (input($_POST, 'aksi') === 'kembali') {
            $id = angka(input($_POST, 'id'));
            $ubah = query('UPDATE peminjaman SET dikembalikan = CURRENT_DATE
                WHERE id = ? AND pengguna_id = ? AND dikembalikan IS NULL', [$id ?: 0, $uid]);
            if ($ubah->rowCount() !== 1) {
                throw new DomainException('Peminjaman tidak ditemukan atau sudah dikembalikan.');
            }
            berhasil('Pengembalian dicatat. Eksemplar kembali tersedia.', 'pages/peminjaman.php');
        }
        $bukuId = angka(input($_POST, 'buku_id'));
        $anggotaId = angka(input($_POST, 'anggota_id'));
        if (!$bukuId || !$anggotaId) {
            throw new DomainException('Pilih buku dan anggota.');
        }
        transaksi(function () use ($uid, $bukuId, $anggotaId) {
            $buku = kunciBuku($bukuId, $uid);
            if (jumlahAktif($bukuId, $uid) >= (int) $buku['eksemplar']) {
                throw new DomainException('Semua eksemplar sudah dipinjam atau sedang tidak tersedia.');
            }
            if (!query('SELECT id FROM anggota WHERE id = ? AND pengguna_id = ?', [$anggotaId, $uid])->fetchColumn()) {
                throw new DomainException('Anggota tidak tersedia.');
            }
            query('INSERT INTO peminjaman (pengguna_id, buku_id, anggota_id, dipinjam, jatuh_tempo)
                VALUES (?, ?, ?, CURRENT_DATE, CURRENT_DATE + INTERVAL 7 DAY)', [$uid, $bukuId, $anggotaId]);
        });
        berhasil('Peminjaman dicatat. Buku jatuh tempo dalam 7 hari.', 'pages/peminjaman.php');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        if ((int) ($exception->errorInfo[1] ?? 0) !== 1452) {
            throw $exception;
        }
        $error = 'Buku atau anggota sudah tidak tersedia.';
    }
}
$bukuList = query('SELECT b.id, b.kode, b.judul, b.eksemplar - (
    SELECT COUNT(*) FROM peminjaman p WHERE p.pengguna_id = b.pengguna_id AND p.buku_id = b.id
        AND p.dikembalikan IS NULL) AS tersedia
    FROM buku b WHERE b.pengguna_id = ? ORDER BY b.judul', [$uid])->fetchAll();
$anggotaList = query('SELECT id, nomor, nama FROM anggota WHERE pengguna_id = ? ORDER BY nama', [$uid])->fetchAll();

$filter = input($_GET, 'status');
$halaman = angka(input($_GET, 'halaman')) ?: 1;
$offset = ($halaman - 1) * 20;
$sql = 'SELECT p.id, p.dipinjam, p.jatuh_tempo, p.dikembalikan, b.judul, a.nama,
    p.jatuh_tempo < CURRENT_DATE AS terlambat
    FROM peminjaman p JOIN buku b ON b.id = p.buku_id JOIN anggota a ON a.id = p.anggota_id
    WHERE p.pengguna_id = ?';
$sql .= match ($filter) {
    'aktif' => ' AND p.dikembalikan IS NULL',
    'terlambat' => ' AND p.dikembalikan IS NULL AND p.jatuh_tempo < CURRENT_DATE',
    'kembali' => ' AND p.dikembalikan IS NOT NULL',
    default => '',
};
$daftar = query($sql . " ORDER BY p.id DESC LIMIT 21 OFFSET $offset", [$uid])->fetchAll();
$berikutnya = count($daftar) > 20;
if ($berikutnya) {
    array_pop($daftar);
}
$tautan = '?status=' . rawurlencode($filter) . '&halaman=';
awal('Peminjaman', 'peminjaman', $error);
?>
<h1>Peminjaman</h1>
<section class="panel">
    <h2>Catat peminjaman</h2>
    <?php if (!$bukuList || !$anggotaList): ?>
        <p>Tambahkan <a href="form-buku.php">buku</a> dan <a href="anggota.php">anggota</a> sebelum mencatat peminjaman.</p>
    <?php else: ?>
        <form method="post" class="form">
            <?= csrf() ?>
            <div class="bidang">
                <label>Buku<select name="buku_id" required><option value="">Pilih buku</option>
                    <?php foreach ($bukuList as $buku): ?>
                        <option value="<?= e($buku['id']) ?>" <?= $buku['tersedia'] < 1 ? 'disabled' : '' ?>
                            <?= (int) $buku['id'] === $bukuId && $buku['tersedia'] > 0 ? 'selected' : '' ?>>
                            <?= e($buku['kode']) ?> · <?= e($buku['judul']) ?> (<?= e($buku['tersedia']) ?> tersedia)
                        </option>
                    <?php endforeach; ?>
                </select></label>
                <label>Anggota<select name="anggota_id" required><option value="">Pilih anggota</option>
                    <?php foreach ($anggotaList as $anggota): ?>
                        <option value="<?= e($anggota['id']) ?>" <?= (int) $anggota['id'] === $anggotaId ? 'selected' : '' ?>>
                            <?= e($anggota['nomor']) ?> · <?= e($anggota['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select></label>
            </div>
            <div class="aksi"><button>Pinjamkan buku</button><small>Masa pinjam 7 hari</small></div>
        </form>
    <?php endif; ?>
</section>
<section class="panel">
    <h2>Riwayat peminjaman</h2>
    <form method="get" class="filter">
        <label>Status<select name="status">
            <?php foreach (['' => 'Semua status', 'aktif' => 'Sedang dipinjam', 'terlambat' => 'Terlambat', 'kembali' => 'Sudah kembali'] as $nilai => $label): ?>
                <option value="<?= e($nilai) ?>" <?= $filter === $nilai ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select></label>
        <div><button>Terapkan</button></div>
    </form>
    <?php if (!$daftar): ?><p class="redup">Tidak ada peminjaman pada halaman ini.</p><?php else: ?>
        <div class="gulir bagian-bawah" tabindex="0" role="region" aria-label="Riwayat peminjaman">
            <table>
                <thead><tr><th>Buku dan anggota</th><th>Pinjam</th><th>Jatuh tempo</th><th>Kembali</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($daftar as $data):
                        [$status, $kelas] = $data['dikembalikan'] ? ['Sudah kembali', 'tersedia']
                            : ($data['terlambat'] ? ['Terlambat', 'habis'] : ['Dipinjam', 'menipis']);
                    ?>
                    <tr>
                        <td><strong><?= e($data['judul']) ?></strong><small><?= e($data['nama']) ?></small></td>
                        <td><?= e($data['dipinjam']) ?></td><td><?= e($data['jatuh_tempo']) ?></td>
                        <td><?= e($data['dikembalikan'] ?? '—') ?></td>
                        <td><span class="status <?= e($kelas) ?>"><?= e($status) ?></span>
                            <?php if (!$data['dikembalikan']): ?>
                            <details class="detail-baris">
                                <summary>Catat kembali</summary>
                                <form method="post">
                                    <?= csrf() ?><input type="hidden" name="id" value="<?= e($data['id']) ?>">
                                    <button class="kecil sekunder" name="aksi" value="kembali">Konfirmasi</button>
                                </form>
                            </details>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?php if ($halaman > 1 || $berikutnya): ?>
        <nav class="aksi halaman" aria-label="Halaman riwayat">
            <?php if ($halaman > 1): ?><a href="<?= e($tautan . ($halaman - 1)) ?>">Sebelumnya</a><?php endif; ?>
            <span>Halaman <?= e($halaman) ?></span>
            <?php if ($berikutnya): ?><a href="<?= e($tautan . ($halaman + 1)) ?>">Berikutnya</a><?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
<?php akhir(); ?>
