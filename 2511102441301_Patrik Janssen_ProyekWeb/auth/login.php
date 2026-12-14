<?php
require __DIR__ . '/../config/aplikasi.php';
require __DIR__ . '/../config/tampilan.php';
if (isset($_SESSION['id'])) {
    pindah('pages/dashboard.php');
}

$error = '';
$username = input($_POST, 'username');
if (post()) {
    periksaCsrf();
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $akun = query('SELECT id, password_hash FROM pengguna WHERE username = ?', [$username])->fetch();
    if ($akun && strlen($password) <= 72 && password_verify($password, $akun['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['id' => (int) $akun['id'], 'username' => $username];
        pindah('pages/dashboard.php');
    }
    $error = 'Nama pengguna atau kata sandi salah.';
}

awal('Masuk', '', $error);
?>
<section class="panel">
    <h1>Masuk</h1>
    <p class="redup">Kelola koleksi, anggota, dan peminjaman buku.</p>
    <form method="post" class="form">
        <?= csrf() ?>
        <label>Nama pengguna<input name="username" maxlength="32" value="<?= e($username) ?>" autocomplete="username" required></label>
        <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
        <button>Masuk</button>
    </form>
    <p>Belum punya akun? <a href="<?= e(url('auth/register.php')) ?>">Daftar</a></p>
</section>
<?php akhir(); ?>
