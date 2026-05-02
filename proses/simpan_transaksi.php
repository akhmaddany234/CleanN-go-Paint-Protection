<?php
// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/../config/database.php';

// Cek apakah koneksi berhasil
if(!$koneksi) {
    die("Koneksi database gagal");
}

// Cek apakah data dikirim via POST
if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Akses langsung tidak diizinkan");
}

// Ambil data dari form
$plat = mysqli_real_escape_string($koneksi, $_POST['plat']);
$layanan = mysqli_real_escape_string($koneksi, $_POST['layanan']);

// Ambil harga (hilangkan titik dari format rupiah)
$harga = str_replace('.', '', $_POST['harga']);
$harga = (int) $harga;

$jumlah = (int) $_POST['jumlah'];
$total = str_replace('.', '', $_POST['total']);
$total = (int) $total;

// Validasi data tidak boleh kosong
if(empty($plat) || empty($layanan) || $harga == 0 || $jumlah == 0) {
    die("Semua field harus diisi dengan benar");
}

// Query simpan ke database
$query = "INSERT INTO transaksi (plat_kendaraan, layanan, harga, jumlah, total) 
          VALUES ('$plat', '$layanan', $harga, $jumlah, $total)";

if (mysqli_query($koneksi, $query)) {
    // Ambil ID transaksi yang baru saja disimpan
    $id_transaksi = mysqli_insert_id($koneksi);
    
    // Redirect ke halaman invoice dengan ID transaksi
    header("Location: ../index.php?page=invoice&id=$id_transaksi");
    exit();
} else {
    echo "Error query: " . $query . "<br>";
    echo "Error message: " . mysqli_error($koneksi);
}
?>