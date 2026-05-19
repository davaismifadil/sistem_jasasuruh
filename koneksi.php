<?php
// ============================================
// KONFIGURASI KONEKSI DATABASE
// Sesuaikan dengan pengaturan XAMPP Anda
// ============================================

$host     = "localhost";
$user     = "root";
$password = "";           // kosong jika XAMPP default
$database = "jasa_suruh";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("<center><h3>Koneksi Database Gagal!</h3><p>" . mysqli_connect_error() . "</p></center>");
}

mysqli_set_charset($koneksi, "utf8");
?>
