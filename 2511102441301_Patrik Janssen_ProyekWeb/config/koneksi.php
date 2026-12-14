<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $host = getenv('PERPUS_DB_HOST') ?: '127.0.0.1';
        $port = getenv('PERPUS_DB_PORT') ?: '3306';
        $name = getenv('PERPUS_DB_NAME') ?: 'perpustakaan_web';
        $user = getenv('PERPUS_DB_USER') ?: 'root';
        $password = getenv('PERPUS_DB_PASSWORD');
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user,
            $password === false ? '' : $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
    }
    return $pdo;
}
