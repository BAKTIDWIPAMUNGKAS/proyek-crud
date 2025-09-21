<?php
// Konfigurasi untuk database LOKAL (XAMPP)
$host = "localhost";
$user = "root"; // <-- Ganti kembali ke 'root'
$pass = "";     // <-- Kosongkan kembali passwordnya
$db_name = "db_kontak";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db_name);

// Cek koneksi
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>