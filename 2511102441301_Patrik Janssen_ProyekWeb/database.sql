CREATE DATABASE IF NOT EXISTS perpustakaan_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_web;

CREATE TABLE pengguna (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(32) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengguna_id INT UNSIGNED NOT NULL,
    kode VARCHAR(30) NOT NULL,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    genre VARCHAR(60) NOT NULL,
    eksemplar INT UNSIGNED NOT NULL,
    sampul MEDIUMBLOB,
    tipe_sampul VARCHAR(20),
    UNIQUE (pengguna_id, kode),
    UNIQUE (pengguna_id, id),
    FOREIGN KEY (pengguna_id) REFERENCES pengguna(id)
) ENGINE=InnoDB;

CREATE TABLE anggota (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengguna_id INT UNSIGNED NOT NULL,
    nomor VARCHAR(30) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    UNIQUE (pengguna_id, nomor),
    UNIQUE (pengguna_id, id),
    FOREIGN KEY (pengguna_id) REFERENCES pengguna(id)
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pengguna_id INT UNSIGNED NOT NULL,
    buku_id INT UNSIGNED NOT NULL,
    anggota_id INT UNSIGNED NOT NULL,
    dipinjam DATE NOT NULL,
    jatuh_tempo DATE NOT NULL,
    dikembalikan DATE DEFAULT NULL,
    INDEX (pengguna_id, buku_id, dikembalikan),
    FOREIGN KEY (pengguna_id, buku_id) REFERENCES buku(pengguna_id, id),
    FOREIGN KEY (pengguna_id, anggota_id) REFERENCES anggota(pengguna_id, id)
) ENGINE=InnoDB;
INSERT INTO pengguna (id, username, password_hash) VALUES (1, 'admin', '$2y$12$eBEbWnoOF5VpM2hMHngk6.cZ72yA91a884TmNboEpaT42lhu7a.pq');
INSERT INTO buku (id, pengguna_id, kode, judul, penulis, genre, eksemplar) VALUES
    (1, 1, 'BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Novel', 3),
    (2, 1, 'BK-002', 'Filosofi Kopi', 'Dee Lestari', 'Cerpen', 1),
    (3, 1, 'BK-003', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel', 2);
INSERT INTO anggota (id, pengguna_id, nomor, nama, email) VALUES
    (1, 1, 'AG-001', 'Nadia Putri', 'nadia@example.test'),
    (2, 1, 'AG-002', 'Raka Pratama', 'raka@example.test');
INSERT INTO peminjaman (pengguna_id, buku_id, anggota_id, dipinjam, jatuh_tempo, dikembalikan) VALUES
    (1, 2, 1, CURRENT_DATE - INTERVAL 2 DAY, CURRENT_DATE + INTERVAL 5 DAY, NULL),
    (1, 1, 2, CURRENT_DATE - INTERVAL 9 DAY, CURRENT_DATE - INTERVAL 2 DAY, CURRENT_DATE - INTERVAL 4 DAY);
