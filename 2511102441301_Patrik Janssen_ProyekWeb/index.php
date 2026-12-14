<?php
require __DIR__ . '/config/aplikasi.php';
pindah(isset($_SESSION['id']) ? 'pages/dashboard.php' : 'auth/login.php');
