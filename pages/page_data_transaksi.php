<?php
include __DIR__ . '/../config/database.php';

// Filter pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';

// Proses hapus data
if(isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    $query_hapus = "DELETE FROM transaksi WHERE id = $id_hapus";
    
    if(mysqli_query($koneksi, $query_hapus)) {
        echo "<script>
                alert('Data berhasil dihapus!');
                window.location.href = '?page=data_transaksi" . ($search ? "&search=$search" : "") . ($filter_tanggal ? "&filter_tanggal=$filter_tanggal" : "") . "';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal menghapus data!');</script>";
    }
}

// Membangun query dengan filter
$query = "SELECT * FROM transaksi WHERE 1=1";

if($search != '') {
    $query .= " AND (plat_kendaraan LIKE '%$search%' OR layanan LIKE '%$search%')";
}

if($filter_tanggal != '') {
    $query .= " AND DATE(tanggal) = '$filter_tanggal'";
}

$query .= " ORDER BY tanggal DESC";
$result = mysqli_query($koneksi, $query);

// Hitung statistik
$query_stats = "SELECT COUNT(*) as total_transaksi, SUM(total) as total_pendapatan FROM transaksi WHERE 1=1";
if($filter_tanggal != '') {
    $query_stats .= " AND DATE(tanggal) = '$filter_tanggal'";
}
$result_stats = mysqli_query($koneksi, $query_stats);
$stats = mysqli_fetch_assoc($result_stats);
$total_transaksi = $stats['total_transaksi'] ?? 0;
$total_pendapatan = $stats['total_pendapatan'] ?? 0;
?>

<div class="card">
    <h2>📊 Data Transaksi</h2>
    
    <!-- Statistik -->
    <div class="stats-card">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px;">
            <div>
                <h3>📋 Total Transaksi</h3>
                <div class="jumlah"><?php echo $total_transaksi; ?> Transaksi</div>
            </div>
            <div>
                <h3>💰 Total Pendapatan</h3>
                <div class="total-uang">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>
    
    <!-- Filter Pencarian -->
    <div class="filter-section">
        <form method="GET" action="">
            <input type="hidden" name="page" value="data_transaksi">
            <div class="filter-row">
                <div class="filter-group">
                    <label>🔍 Cari (Plat/Layanan)</label>
                    <input type="text" name="search" placeholder="Cari plat atau layanan..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="filter-group">
                    <label>📅 Filter Tanggal</label>
                    <input type="date" name="filter_tanggal" value="<?php echo $filter_tanggal; ?>">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-cari">🔍 Cari</button>
                    <a href="?page=data_transaksi" class="btn-reset" style="text-decoration: none; display: inline-block; text-align: center; line-height: 38px;">🔄 Reset</a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Tabel Data -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Plat Kendaraan</th>
                    <th>Layanan</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                            <td><?php echo htmlspecialchars($row['plat_kendaraan']); ?></td>
                            <td><?php echo htmlspecialchars($row['layanan']); ?></td>
                            <td><?php echo htmlspecialchars($row['harga']); ?></td>
                            <td><?php echo htmlspecialchars($row['jumlah']); ?></td>
                            <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="index.php?page=invoice&id=<?php echo $row['id']; ?>" class="btn-invoice">
                                    🧾 Invoice
                                </a>
                                <a href="?page=data_transaksi&hapus=<?php echo $row['id']; ?><?php echo $search ? "&search=$search" : ""; ?><?php echo $filter_tanggal ? "&filter_tanggal=$filter_tanggal" : ""; ?>" 
                                   class="btn-hapus" 
                                   onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    🗑️ Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px;">
                            😕 Tidak ada data transaksi
                            <?php if($search || $filter_tanggal): ?>
                                <br><small>dengan kriteria pencarian yang dipilih</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>