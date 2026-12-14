<?php
declare(strict_types=1);

require_once __DIR__ . '/koneksi.php';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    exit('Aplikasi mengalami kendala. Periksa konfigurasi database dan log PHP.');
});

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path): string
{
    $directory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if (basename($_SERVER['SCRIPT_NAME']) !== 'index.php'
        && in_array(basename($directory), ['pages', 'auth'], true)) {
        $directory = dirname($directory);
    }
    return rtrim($directory, '/') . '/' . ltrim($path, '/');
}

function pindah(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function pengguna(): int
{
    if (!isset($_SESSION['id'])) {
        pindah('auth/login.php');
    }
    return (int) $_SESSION['id'];
}

function input(array $source, string $name): string
{
    return is_string($source[$name] ?? null) ? trim($source[$name]) : '';
}

function angka(string $value, int $min = 1): int|false
{
    return filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => 1000000000],
    ]);
}

function panjang(string $value, int $limit): bool
{
    return $value !== '' && mb_strlen($value) <= $limit;
}

function query(string $sql, array $args = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($args);
    return $statement;
}

function post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function periksaCsrf(): void
{
    if (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Formulir tidak valid atau kedaluwarsa. Kembali dan muat ulang halaman.');
    }
}

function berhasil(string $message, string $path): never
{
    $_SESSION['pesan'] = $message;
    pindah($path);
}

function takDitemukan(): never
{
    http_response_code(404);
    exit('Data tidak ditemukan.');
}
