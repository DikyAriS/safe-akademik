<?php
$host = 'localhost';
$user = 'phpmyadmin';
$pass = 'kaii88';          // sesuaikan password MySQL Anda
$db   = 'akademik';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}

// Pastikan tabel users memiliki kolom 'password' bertipe VARCHAR(255) untuk hash bcrypt.
?>