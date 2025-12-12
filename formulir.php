<?php
include 'koneksi.php'; // Hubungkan ke database

$pesan_error = '';
$pesan_sukses = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari formulir
    $nama = $_POST['nama_pelanggan'] ?? '';
    $varian = $_POST['varian_cookies'] ?? '';
    $jumlah = $_POST['jumlah'] ?? 0;
    
    // --- VARIABEL BARU ---
    $alamat = $_POST['alamat_pengiriman'] ?? '';
    $catatan = $_POST['catatan'] ?? '';
    $pembayaran = $_POST['metode_pembayaran'] ?? '';
    // ---------------------

    // Sanitize data untuk keamanan
    $nama = mysqli_real_escape_string($koneksi, $nama);
    $varian = mysqli_real_escape_string($koneksi, $varian);
    $jumlah = (int)$jumlah;
    
    // --- SANITIZE VARIABEL BARU ---
    $alamat = mysqli_real_escape_string($koneksi, $alamat);
    $catatan = mysqli_real_escape_string($koneksi, $catatan);
    $pembayaran = mysqli_real_escape_string($koneksi, $pembayaran);
    // ------------------------------

    // Validasi dasar
    if (!empty($nama) && !empty($varian) && $jumlah > 0 && !empty($alamat) && !empty($pembayaran)) {
        
        // Query INSERT dengan kolom baru
        $sql = "INSERT INTO pemesanan (nama_pelanggan, varian_cookies, jumlah, alamat_pengiriman, catatan, metode_pembayaran, tanggal_pesanan) 
                VALUES ('$nama', '$varian', $jumlah, '$alamat', '$catatan', '$pembayaran', NOW())";
            
        if (mysqli_query($koneksi, $sql)) {
            // Arahkan ke halaman data setelah sukses
            header("Location: data.php?status=sukses");
            exit; 
        } else {
            $pesan_error = "❌ Gagal membuat pesanan: " . mysqli_error($koneksi);
        }
    } else {
        $pesan_error = "❌ Harap lengkapi semua kolom wajib formulir.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pemesanan Sorva Bakery</title>
    <style>
        body { font-family: sans-serif; background-color: #f7f3e8; color: #333; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #8b4513; text-align: center; border-bottom: 2px solid #8b4513; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control, .form-select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #8b4513; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        .btn-submit:hover { background-color: #6a340e; }
        .alert-error { background-color: #fdd; border: 1px solid #f99; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .btn-data { display: inline-block; margin-top: 20px; text-align: center; text-decoration: none; color: #8b4513; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pesan Cookies Anda Sekarang!</h2>

        <?php if ($pesan_error): ?>
            <div class="alert-error"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="nama_pelanggan">Nama Anda:</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="varian_cookies">Varian Cookies:</label>
                <select id="varian_cookies" name="varian_cookies" class="form-select" required>
                    <option value="" disabled selected>--- Pilih Varian ---</option>
                    <option value="Choco Chip Klasik">Choco Chip Klasik</option>
                    <option value="Red Velvet">Red Velvet</option>
                    <option value="Matcha White">Matcha White</option>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Pesanan (box):</label>
                <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" required>
            </div>

            <div class="form-group">
                <label for="alamat_pengiriman">Alamat Pengiriman Lengkap:</label>
                <textarea id="alamat_pengiriman" name="alamat_pengiriman" class="form-control" rows="3" placeholder="Jalan, Nomor Rumah, Kota, Kode Pos" required></textarea>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan Tambahan (misalnya: alergi, jam kirim):</label>
                <textarea id="catatan" name="catatan" class="form-control" rows="2" placeholder="Tinggalkan catatan jika ada..."></textarea>
            </div>

            <div class="form-group">
                <label for="metode_pembayaran">Metode Pembayaran:</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="form-select" required>
                    <option value="" disabled selected>--- Pilih Metode ---</option>
                    <option value="Transfer Bank">Transfer Bank (BCA/Mandiri)</option>
                    <option value="COD">Cash On Delivery (Bayar di Tempat)</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>
            <button type="submit" class="btn-submit">Pesan Sekarang</button>
        </form>

        <p><a href="data.php" class="btn-data">Lihat Daftar Pesanan</a></p>
    </div>
</body>
</html>