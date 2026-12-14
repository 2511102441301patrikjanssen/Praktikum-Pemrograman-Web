# Ruang Baca

Ruang Baca adalah aplikasi Perpustakaan Sederhana untuk proyek individu Pemrograman Web Dasar. Aplikasi menggunakan PHP native, PDO MySQL, HTML5 semantik, dan CSS native responsif dengan Flexbox, Grid, serta media queries.

## Instalasi di localhost

1. Siapkan XAMPP atau Laragon dengan PHP 8.1 atau lebih baru. PHP memerlukan ekstensi `pdo_mysql`, `mbstring`, dan `fileinfo`.
2. Ekstrak ZIP, lalu salin folder `perpustakaan` ke `htdocs` (XAMPP) atau `www` (Laragon).
3. Nyalakan Apache dan layanan database. Pada tingkat server di phpMyAdmin, buka **Impor** dan pilih `database.sql`. Jalankan satu kali di instalasi baru. Skrip membuat database `perpustakaan_web` beserta data contoh.
4. Jika konfigurasi lokal berbeda, edit nilai default di `config/koneksi.php`. Konfigurasi bawaan menggunakan `127.0.0.1:3306`, akun database `root`, dan kata sandi kosong. Variabel lingkungan yang didukung adalah `PERPUS_DB_HOST`, `PERPUS_DB_PORT`, `PERPUS_DB_NAME`, `PERPUS_DB_USER`, dan `PERPUS_DB_PASSWORD`.
5. Buka `http://localhost/perpustakaan/`. Sertakan port Apache di alamat jika server memakai port selain 80.

Unggah sampul mendukung JPG, PNG, atau WebP hingga 1 MB. Jika pengaturan PHP membatasi ukuran lebih kecil, atur `upload_max_filesize` minimal `1M` dan `post_max_size` minimal `2M`. Sampul disimpan di database dan ikut dalam cadangannya.

## Akun demo admin

| Nama pengguna | Kata sandi |
| --- | --- |
| `admin` | `admin123` |

Akun demo berisi buku, anggota, dan riwayat contoh. Akun baru memiliki akses pengelolaan yang sama dan memulai dengan koleksi kosong. Data tiap akun terpisah.

## Alur demo

1. Masuk ke akun demo dan lihat ringkasan serta daftar buku yang jatuh tempo paling dekat.
2. Buat anggota di **Anggota**. Tambahkan buku dengan satu eksemplar dan sampul di **Buku**. Coba cari berdasarkan kode, judul, atau penulis, lalu filter berdasarkan genre.
3. Sebelum mencatat peminjaman, coba edit data anggota dan buku. Untuk mendemokan hapus, gunakan anggota atau buku tambahan yang belum memiliki riwayat.
4. Pilih **Pinjamkan** di katalog, pilih anggota, lalu simpan. Ketersediaan berubah dari satu menjadi nol. Jatuh tempo ditetapkan tujuh hari setelah tanggal pinjam menurut tanggal server database.
5. Di **Peminjaman**, gunakan filter **Sedang dipinjam**, lalu buka **Catat kembali** dan klik **Konfirmasi**. Buku langsung tersedia kembali dan riwayat menyimpan tanggal kembali. Filter **Terlambat** menampilkan pinjaman aktif yang telah melewati tanggal jatuh tempo.
6. Keluar, lalu uji pendaftaran akun baru.

Buku dan anggota terhubung melalui tabel `peminjaman`. Buku atau anggota yang memiliki riwayat tetap disimpan agar catatan peminjaman bisa dibaca. Buku tanpa riwayat dan anggota tanpa riwayat bisa dihapus. Jumlah eksemplar buku yang sedang dipinjam tidak dapat dikurangi hingga di bawah jumlah pinjaman aktif.

## Struktur kode

- `index.php` mengarahkan pengunjung sesuai status sesi.
- `auth/` menangani daftar, masuk, dan keluar.
- `pages/buku.php` dan `pages/form-buku.php` menangani katalog serta CRUD buku. `pages/sampul.php` menampilkan sampul setelah memeriksa sesi dan kepemilikan.
- `pages/anggota.php` menangani CRUD anggota.
- `pages/peminjaman.php` menangani peminjaman, pengembalian, dan riwayat.
- `config/` mengelola koneksi, fungsi bersama, dan tampilan. `assets/css/style.css` memuat gaya responsif.
- `database.sql` memuat skema dan data contoh.

Kata sandi dibuat dengan `password_hash()` dan diperiksa dengan `password_verify()`. Login mengganti ID sesi. Formulir perubahan data memakai token CSRF. Query dengan data masukan memakai prepared statements, sedangkan output teks di-escape dengan `htmlspecialchars()`. Peminjaman mengunci baris buku dalam transaksi saat memeriksa ketersediaan dan menambah riwayat.
