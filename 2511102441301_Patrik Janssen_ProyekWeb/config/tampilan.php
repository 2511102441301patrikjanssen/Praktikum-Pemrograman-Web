<?php
declare(strict_types=1);

function awal(string $judul, string $aktif = '', string $error = ''): void
{
    $ikonBuku = 'M12 5v16 M12 5C9 3 6 3 3 4v15c3-1 6-1 9 2 3-3 6-3 9-2V4c-3-1-6-1-9 1z';
    $login = isset($_SESSION['id']);
    $pesan = $_SESSION['pesan'] ?? '';
    unset($_SESSION['pesan']);
    ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | Ruang Baca</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="header">
    <div class="bungkus bar">
        <a class="merek" href="<?= e(url('index.php')) ?>"><span aria-hidden="true">
                <svg class="ikon-menu" viewBox="0 0 24 24" focusable="false">
                    <path d="<?= e($ikonBuku) ?>"/>
                </svg>
            </span>Ruang Baca</a>
        <?php if ($login): ?>
            <nav class="navigasi-utama" aria-label="Navigasi utama">
                <?php
                $menu = [
                    'dashboard' => ['Ringkasan', 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
                    'buku' => ['Buku', $ikonBuku],
                    'anggota' => ['Anggota', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M22 21v-2a4 4 0 0 0-3-3.87 M17 4.13a4 4 0 0 1 0 7.74 M13 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0z'],
                    'peminjaman' => ['Peminjaman', 'M4 7h16m-4-4 4 4-4 4 M20 17H4m4-4-4 4 4 4'],
                ];
                foreach ($menu as $halaman => [$label, $ikon]):
                    ?>
                    <a href="<?= e(url("pages/$halaman.php")) ?>" <?= $aktif === $halaman ? 'aria-current="page"' : '' ?>>
                        <svg class="ikon-menu" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="<?= e($ikon) ?>"/>
                        </svg>
                        <?= e($label) ?>
                    </a>
                <?php endforeach; ?>
                <form action="<?= e(url('auth/logout.php')) ?>" method="post">
                    <?= csrf() ?><button class="kecil sekunder">Keluar</button>
                </form>
            </nav>
        <?php endif; ?>
    </div>
</header>
<main class="bungkus <?= $login ? '' : 'autentikasi' ?>">
    <?php if ($pesan !== ''): ?><p class="pesan" role="status"><?= e($pesan) ?></p><?php endif; ?>
    <?php if ($error !== ''): ?><p class="pesan gagal" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php
}

function akhir(): void
{
    ?>
</main>
<footer class="bungkus kaki">Ruang Baca · Proyek Pemrograman Web Dasar</footer>
</body>
</html>
    <?php
}
