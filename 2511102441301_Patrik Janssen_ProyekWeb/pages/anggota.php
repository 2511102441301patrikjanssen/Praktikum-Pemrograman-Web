<?php
require __DIR__ . '/../config/perpustakaan.php';

$uid = pengguna();
$id = angka(input($_GET, 'id'));
$error = '';
$anggota = ['nomor' => '', 'nama' => '', 'email' => ''];
if (isset($_GET['id'])) {
    $anggota = query('SELECT nomor, nama, email FROM anggota WHERE id = ? AND pengguna_id = ?', [$id ?: 0, $uid])->fetch();
    if (!$anggota) {
        takDitemukan();
    }
}
if (post()) {
    periksaCsrf();
    try {
        if ($id && input($_POST, 'aksi') === 'hapus') {
            query('DELETE FROM anggota WHERE id = ? AND pengguna_id = ?', [$id, $uid]);
            berhasil('Anggota dihapus.', 'pages/anggota.php');
        }
        foreach (array_keys($anggota) as $field) {
            $anggota[$field] = input($_POST, $field);
        }
        if (!panjang($anggota['nomor'], 30) || !panjang($anggota['nama'], 100)
            || !panjang($anggota['email'], 150) || !filter_var($anggota['email'], FILTER_VALIDATE_EMAIL)) {
            throw new DomainException('Isi nomor anggota, nama, dan alamat email yang valid.');
        }
        $args = [$anggota['nomor'], $anggota['nama'], $anggota['email']];
        if ($id) {
            query('UPDATE anggota SET nomor = ?, nama = ?, email = ? WHERE id = ? AND pengguna_id = ?', [...$args, $id, $uid]);
            berhasil('Anggota diperbarui.', 'pages/anggota.php');
        }
        query('INSERT INTO anggota (nomor, nama, email, pengguna_id) VALUES (?, ?, ?, ?)', [...$args, $uid]);
        berhasil('Anggota ditambahkan.', 'pages/anggota.php');
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    } catch (PDOException $exception) {
        $error = match ((int) ($exception->errorInfo[1] ?? 0)) {
            1062 => 'Nomor anggota sudah digunakan.',
            1451 => 'Anggota ini memiliki riwayat peminjaman dan tidak bisa dihapus.',
            default => throw $exception,
        };
    }
}
$cari = mb_substr(input($_GET, 'cari'), 0, 150);
$sql = 'SELECT id, nomor, nama, email FROM anggota WHERE pengguna_id = ?';
$args = [$uid];
if ($cari !== '') {
    $sql .= ' AND (nama LIKE ? OR nomor LIKE ?)';
    $kata = '%' . $cari . '%';
    array_push($args, $kata, $kata);
}
$daftar = query($sql . ' ORDER BY nama, id', $args)->fetchAll();

awal('Anggota', 'anggota', $error);
?>
<h1>Anggota</h1>
<div class="kolom">
    <section class="panel">
        <h2><?= $id ? 'Edit anggota' : 'Tambah anggota' ?></h2>
        <form method="post" class="form">
            <?= csrf() ?>
            <label>Nomor anggota<input name="nomor" maxlength="30" value="<?= e($anggota['nomor']) ?>" required></label>
            <label>Nama lengkap<input name="nama" maxlength="100" value="<?= e($anggota['nama']) ?>" required></label>
            <label>Email<input type="email" name="email" maxlength="150" value="<?= e($anggota['email']) ?>" required></label>
            <div class="aksi"><button class="<?= $id ? 'tombol-edit' : 'tombol-tambah' ?>">Simpan anggota</button>
                <?php if ($id): ?><a href="anggota.php">Batal</a><?php endif; ?></div>
        </form>
        <?php if ($id): ?>
            <details class="hapus">
                <summary>Hapus anggota</summary>
                <p>Anggota hanya bisa dihapus jika belum memiliki riwayat peminjaman.</p>
                <form method="post"><?= csrf() ?><button class="bahaya" name="aksi" value="hapus">Ya, hapus anggota</button></form>
            </details>
        <?php endif; ?>
    </section>
    <section class="panel">
        <h2>Daftar anggota</h2>
        <form method="get" action="anggota.php" class="form">
            <label>Cari nama atau nomor anggota<input name="cari" maxlength="150" value="<?= e($cari) ?>"></label>
            <div class="aksi"><button>Cari</button><?php if ($cari !== ''): ?><a href="anggota.php">Reset</a><?php endif; ?></div>
        </form>
        <?php if (!$daftar): ?><p class="redup">Tidak ada anggota yang cocok.</p><?php else: ?>
            <ul class="daftar bagian-bawah">
            <?php foreach ($daftar as $data): ?>
                <li><div><strong><?= e($data['nama']) ?></strong><small><?= e($data['nomor']) ?> · <?= e($data['email']) ?></small></div>
                    <a class="tombol kecil tombol-edit" href="?id=<?= e($data['id']) ?>">Edit</a></li>
            <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php akhir(); ?>
