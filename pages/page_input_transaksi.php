<?php
// Include koneksi database untuk mengambil data layanan (nanti)
?>

<div class="card">
    <h2>📝 Input Transaksi Cuci Mobil</h2>
    
    <form id="formTransaksi" action="proses/simpan_transaksi.php" method="POST">
        <div class="form-group">
            <label for="plat">Plat Kendaraan</label>
            <input type="text" id="plat" name="plat" placeholder="Contoh: B 1234 CD" required>
        </div>

        <div class="form-group">
            <label for="layanan">Pilih Layanan</label>
            <select id="layanan" name="layanan" required>
                <option value="">-- Pilih Layanan --</option>
                <option value="Cuci Mobil Reguler" data-harga="30000">Cuci Mobil Reguler - Rp 30.000</option>
                <option value="Cuci Mobil Premium" data-harga="50000">Cuci Mobil Premium - Rp 50.000</option>
                <option value="Salon Mobil" data-harga="100000">Salon Mobil - Rp 100.000</option>
                <option value="Cuci Motor Reguler" data-harga="15000">Cuci Motor Reguler - Rp 15.000</option>
                <option value="Cuci Motor Premium" data-harga="25000">Cuci Motor Premium - Rp 25.000</option>
            </select>
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="text" id="harga" name="harga" readonly>
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" value="1" min="1" required>
        </div>

        <div class="form-group">
            <label for="total">Total Bayar (Rp)</label>
            <input type="text" id="total" name="total" readonly>
        </div>

        <button type="submit" class="btn-simpan">💾 Simpan Transaksi</button>
    </form>
</div>

<script>
// Auto fill harga dan total berdasarkan pilihan layanan
document.getElementById('layanan').addEventListener('change', function() {
    let selectedOption = this.options[this.selectedIndex];
    let harga = selectedOption.getAttribute('data-harga');
    
    if (harga) {
        document.getElementById('harga').value = formatRupiah(harga);
        hitungTotal();
    } else {
        document.getElementById('harga').value = '';
        document.getElementById('total').value = '';
    }
});

// Hitung total saat jumlah berubah
document.getElementById('jumlah').addEventListener('input', function() {
    hitungTotal();
});

function hitungTotal() {
    let hargaText = document.getElementById('harga').value;
    let harga = parseInt(hargaText.replace(/[^0-9]/g, '')) || 0;
    let jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    let total = harga * jumlah;
    
    document.getElementById('total').value = formatRupiah(total);
}

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}
</script>