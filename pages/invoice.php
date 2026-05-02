<?php
include __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id == 0) {
    echo "<div class='card'><h2>⚠️ Transaksi tidak ditemukan</h2></div>";
    exit;
}

$query = "SELECT * FROM transaksi WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) == 0) {
    echo "<div class='card'><h2>⚠️ Transaksi tidak ditemukan</h2></div>";
    exit;
}

$data = mysqli_fetch_assoc($result);
?>

<div class="card" id="invoice-area">
    <!-- Header -->
    <div style="text-align: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px dashed #ddd;">
        <h2 style="color: #1e3a5f; margin-bottom: 10px;">🧼 FRESH WASH CAR</h2>
        <p style="color: #666; margin: 5px 0;">Jl. Cuci Mobil No. 123, Kota Bersih</p>
        <p style="color: #666; margin: 5px 0;">Telp: 0812-3456-7890 | WhatsApp: 0812-3456-7890</p>
        <hr style="margin: 10px 0;">
        <h3 style="color: #1976d2;">STRUK PEMBAYARAN</h3>
    </div>

    <!-- Detail Transaksi -->
    <table style="width: 100%; margin-bottom: 20px; border-collapse: collapse;">
        <tr style="background-color: #f8f9fa;">
            <td style="padding: 10px;"><strong>No. Transaksi</strong></td>
            <td style="padding: 10px;">:</td>
            <td style="padding: 10px;"><strong style="color: #1976d2;">#<?php echo str_pad($data['id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
        </tr>
        <tr>
            <td style="padding: 8px;"><strong>Tanggal</strong></td>
            <td style="padding: 8px;">:</td>
            <td style="padding: 8px;"><?php echo date('d/m/Y H:i:s', strtotime($data['tanggal'])); ?></td>
        </tr>
        <tr style="background-color: #f8f9fa;">
            <td style="padding: 8px;"><strong>Plat Kendaraan</strong></td>
            <td style="padding: 8px;">:</td>
            <td style="padding: 8px;"><?php echo strtoupper(htmlspecialchars($data['plat_kendaraan'])); ?></td>
        </tr>
        <tr>
            <td style="padding: 8px;"><strong>Layanan</strong></td>
            <td style="padding: 8px;">:</td>
            <td style="padding: 8px;"><?php echo htmlspecialchars($data['layanan']); ?></td>
        </tr>
        <tr style="background-color: #f8f9fa;">
            <td style="padding: 8px;"><strong>Harga Satuan</strong></td>
            <td style="padding: 8px;">:</td>
            <td style="padding: 8px;">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td style="padding: 8px;"><strong>Jumlah</strong></td>
            <td style="padding: 8px;">:</td>
            <td style="padding: 8px;"><?php echo $data['jumlah']; ?> x</td>
        </tr>
        <tr style="border-top: 2px dashed #ddd; border-bottom: 2px dashed #ddd; background-color: #e3f2fd;">
            <td style="padding: 12px;"><strong style="font-size: 16px;">TOTAL BAYAR</strong></td>
            <td style="padding: 12px;"><strong style="font-size: 16px;">:</strong></td>
            <td style="padding: 12px;"><strong style="font-size: 18px; color: #2e7d32;">Rp <?php echo number_format($data['total'], 0, ',', '.'); ?></strong></td>
        </tr>
    </table>

    <!-- Footer -->
    <div style="text-align: center; margin-top: 20px; padding-top: 15px; border-top: 2px dashed #ddd;">
        <p style="margin: 5px 0;">Terima kasih telah menggunakan layanan kami!</p>
        <p style="margin: 5px 0; color: #1976d2;">✨ Cuci Mobil - Cepat, Bersih, dan Ramah ✨</p>
        <p style="margin: 5px 0; font-size: 12px; color: #999;">Simpan struk ini sebagai bukti pembayaran</p>
    </div>

    <!-- Tombol Aksi -->
    <div style="text-align: center; margin-top: 25px;">
        <button onclick="window.print()" class="btn-simpan" style="width: auto; padding: 10px 30px; margin-right: 10px;">
            🖨️ Print Struk
        </button>
    </div>
</div>

<style>
@media print {
    .sidebar, .btn-simpan, .btn-invoice, .btn-hapus, a, button {
        display: none !important;
    }
    .card {
        box-shadow: none;
        padding: 0;
        margin: 0;
    }
    body {
        background: white;
        margin: 0;
        padding: 0;
    }
    .main-content {
        padding: 0;
    }
    #invoice-area {
        margin: 0;
        padding: 10px;
    }
}
</style>