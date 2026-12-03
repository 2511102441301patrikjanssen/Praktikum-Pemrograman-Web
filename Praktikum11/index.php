<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasar Pemrograman PHP | Patrik Janssen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
// Variabel untuk identitas dan contoh nilai latihan.
$nama = "Patrik Janssen";
$nim = "2511102441301";
$nilaiTugas = 84;
$nilaiKuis = 90;

// Operator aritmatika: penjumlahan dan pembagian.
$total = $nilaiTugas + $nilaiKuis;
$rataRata = $total / 2;

// Fungsi dengan parameter yang langsung menampilkan teks.
function sapaMahasiswa($namaMahasiswa) {
    echo "Halo, $namaMahasiswa!";
}

// Fungsi yang mengembalikan hasil perhitungan.
function hitungRataRata($tugas, $kuis) {
    return ($tugas + $kuis) / 2;
}
?>
<main>
    <header>
        <p class="label">PEMROGRAMAN WEB / PRAKTIKUM 11</p>
        <h1>Dasar Pemrograman PHP</h1>
        <p><?php echo "$nama | NIM $nim"; ?></p>
    </header>
    <div class="grid">
        <section>
            <h2>1. Perintah echo</h2>
            <?php echo "<p>Selamat datang di praktikum PHP.</p>"; ?>
        </section>
        <section>
            <h2>2. Variabel</h2>
            <p>Nama: <?php echo $nama; ?></p>
            <p>Nilai tugas: <?php echo $nilaiTugas; ?></p>
            <p>Nilai kuis: <?php echo $nilaiKuis; ?></p>
        </section>
        <section>
            <h2>3. Operator aritmatika</h2>
            <?php
            echo "<p>Total: $nilaiTugas + $nilaiKuis = $total</p>";
            echo "<p>Rata-rata: $total / 2 = $rataRata</p>";
            ?>
        </section>
        <section>
            <h2>4. Percabangan if-else</h2>
            <?php
            if ($rataRata >= 75) {
                echo "<p>Status: Lulus (rata-rata $rataRata).</p>";
            } else {
                echo "<p>Status: Perlu latihan (rata-rata $rataRata).</p>";
            }
            ?>
        </section>
        <section>
            <h2>5. Perulangan for</h2>
            <?php
            for ($i = 1; $i <= 5; $i++) {
                echo "<p>Latihan ke-$i</p>";
            }
            ?>
        </section>
        <section>
            <h2>6. Fungsi</h2>
            <p><?php sapaMahasiswa($nama); ?></p>
            <p>Hasil return: <?php echo hitungRataRata($nilaiTugas, $nilaiKuis); ?></p>
        </section>
    </div>
    <footer>Nilai pada halaman ini merupakan data contoh untuk latihan PHP.</footer>
</main>
</body>
</html>
