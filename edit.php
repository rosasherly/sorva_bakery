<?php
// 1. KONEKSI KE DATABASE
include 'koneksi.php'; 

$pesan_error = '';
$data_lama = [];

// 2. Ambil ID dari URL (GET)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: data.php");
    exit;
}
$id_edit = (int)$_GET['id'];

// 3. Logika UPDATE data (ketika form di-submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari formulir
    $nama = $_POST['nama_pelanggan'] ?? '';
    $varian = $_POST['varian_cookies'] ?? '';
    $jumlah = $_POST['jumlah'] ?? 0;
    
    // --- VARIABEL BARU (dan ID lama) ---
    $alamat = $_POST['alamat_pengiriman'] ?? '';
    $catatan = $_POST['catatan'] ?? '';
    $pembayaran = $_POST['metode_pembayaran'] ?? '';
    $id_lama = $_POST['id_pemesanan'] ?? 0; 
    // ------------------------------------

    // Sanitize data
    $nama = mysqli_real_escape_string($koneksi, $nama);
    $varian = mysqli_real_escape_string($koneksi, $varian);
    $jumlah = (int)$jumlah;
    
    // Sanitize variabel baru
    $alamat = mysqli_real_escape_string($koneksi, $alamat);
    $catatan = mysqli_real_escape_string($koneksi, $catatan);
    $pembayaran = mysqli_real_escape_string($koneksi, $pembayaran);
    $id_lama = (int)$id_lama; // ID yang harus di-update

    if (!empty($nama) && !empty($varian) && $jumlah > 0 && !empty($alamat) && !empty($pembayaran)) {
        
        // Query UPDATE dengan semua kolom (MENGGUNAKAN id_pesanan)
        $sql_update = "UPDATE pemesanan SET 
                       nama_pelanggan = '$nama', 
                       varian_cookies = '$varian', 
                       jumlah = $jumlah,
                       alamat_pengiriman = '$alamat', 
                       catatan = '$catatan', 
                       metode_pembayaran = '$pembayaran' 
                       WHERE id_pemesanan = $id_lama";
            
        if (mysqli_query($koneksi, $sql_update)) {
            header("Location: data.php?status=diubah");
            exit; 
        } else {
            $pesan_error = "❌ Gagal memperbarui pesanan: " . mysqli_error($koneksi);
        }
    } else {
        $pesan_error = "❌ Harap lengkapi semua kolom wajib formulir.";
    }
}

// 4. Ambil data lama untuk ditampilkan di form (READ by ID)
// Menggunakan nama kolom PRIMARY KEY yang benar: id_pesanan
$sql_select = "SELECT * FROM pemesanan WHERE id_pemesanan = $id_edit"; 
$result_select = mysqli_query($koneksi, $sql_select);

if (mysqli_num_rows($result_select) == 1) {
    $data_lama = mysqli_fetch_assoc($result_select);
} else {
    header("Location: data.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan #<?php echo $id_edit; ?></title>
    <style>
        body { font-family: sans-serif; background-color: #f7f3e8; color: #333; margin: 40px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #8b4513; text-align: center; border-bottom: 2px solid #8b4513; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-control, .form-select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        .btn-submit:hover { background-color: #0056b3; }
        .alert-error { background-color: #fdd; border: 1px solid #f99; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .btn-back { display: inline-block; margin-top: 20px; text-align: center; text-decoration: none; color: #8b4513; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Pesanan (ID: <?php echo htmlspecialchars($data_lama['id_pemesanan']); ?>)</h2>

        <?php if ($pesan_error): ?>
            <div class="alert-error"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?php echo $id_edit; ?>">
            
            <input type="hidden" name="id_pemesanan" value="<?php echo htmlspecialchars($data_lama['id_pemesanan']); ?>">
            
            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan:</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" 
                       value="<?php echo htmlspecialchars($data_lama['nama_pelanggan']); ?>" required>
            </div>

            <div class="form-group">
                <label for="varian_cookies">Varian Cookies:</label>
                <select id="varian_cookies" name="varian_cookies" class="form-select" required>
                    <?php 
                        $varians = ["Choco Chip Klasik", "Red Velvet", "Matcha White"];
                        $selected_varian = $data_lama['varian_cookies'];
                        foreach ($varians as $v) {
                            $selected = ($v == $selected_varian) ? 'selected' : '';
                            echo "<option value=\"$v\" $selected>$v</option>";
                        }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Pesanan (box):</label>
                <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" 
                       value="<?php echo htmlspecialchars($data_lama['jumlah']); ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat_pengiriman">Alamat Pengiriman Lengkap:</label>
                <textarea id="alamat_pengiriman" name="alamat_pengiriman" class="form-control" rows="3" required><?php echo htmlspecialchars($data_lama['alamat_pengiriman']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan Tambahan:</label>
                <textarea id="catatan" name="catatan" class="form-control" rows="2"><?php echo htmlspecialchars($data_lama['catatan']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="metode_pembayaran">Metode Pembayaran:</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="form-select" required>
                    <?php 
                        $metodes = ["Transfer Bank", "COD", "QRIS"];
                        $selected_metode = $data_lama['metode_pembayaran'];
                        foreach ($metodes as $m) {
                            $selected = ($m == $selected_metode) ? 'selected' : '';
                            echo "<option value=\"$m\" $selected>$m</option>";
                        }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
        </form>

        <p><a href="data.php" class="btn-back">← Kembali ke Daftar Pesanan</a></p>
    </div>
</body>
</html>
<?php
mysqli_close($koneksi);
?>