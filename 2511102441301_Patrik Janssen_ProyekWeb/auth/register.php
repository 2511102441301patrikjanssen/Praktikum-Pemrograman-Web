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
    if (!preg_match('/\A[a-zA-Z0-9_]{3,32}\z/', $username)) {
        $error = 'Nama pengguna harus berisi 3–32 huruf, angka, atau garis bawah.';
    } elseif (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Kata sandi harus berukuran 8–72 byte.';
    } else {
        try {
            query('INSERT INTO pengguna (username, password_hash) VALUES (?, ?)',
                [$username, password_hash($password, PASSWORD_DEFAULT)]);
            berhasil('Akun berhasil dibuat. Silakan masuk.', 'auth/login.php');
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }
            $error = 'Nama pengguna sudah dipakai.';
        }
    }
}

awal('Daftar', '', $error);
?>
<section class="panel">
    <h1>Buat akun</h1>
    <form method="post" class="form">
        <?= csrf() ?>
        <label>Nama pengguna<input name="username" value="<?= e($username) ?>" pattern="[A-Za-z0-9_]{3,32}" autocomplete="username" required>
            <small>3–32 huruf, angka, atau garis bawah.</small></label>
        <label>Kata sandi<input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required></label>
        <button>Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="<?= e(url('auth/login.php')) ?>">Masuk</a></p>
</section>
<?php akhir(); ?>
