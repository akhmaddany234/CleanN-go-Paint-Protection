<?php
include __DIR__ . '/../config/database.php';

// Ambil semua transaksi
$query = "SELECT * FROM transaksi ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="card">
    <h2>Invoice</h2>
    
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Plat Kendaraan</th>
                <th>Layanan</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td data-label="Tanggal"><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                        <td data-label="Plat"><?php echo htmlspecialchars($row['plat_kendaraan']); ?></td>
                        <td data-label="Layanan"><?php echo htmlspecialchars($row['layanan']); ?></td>
                        <td data-label="Total">Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                        <td data-label="Aksi">
                            <a href="index.php?page=invoice&id=<?php echo $row['id']; ?>" class="btn-invoice">
                                🧾 Invoice
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada transaksi</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>