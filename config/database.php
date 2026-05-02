<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_kasir_cuci";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset agar tidak error dengan huruf Indonesia
mysqli_set_charset($koneksi, "utf8");
?>