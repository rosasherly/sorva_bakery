<?php
include 'koneksi.php'; // Hubungkan ke database

// Query untuk mengambil semua data pemesanan (urutan terbaru di atas)
$sql = "SELECT id_pemesanan, nama_pelanggan, varian_cookies, jumlah, alamat_pengiriman, catatan, metode_pembayaran, tanggal_pesanan FROM pemesanan ORDER BY tanggal_pesanan DESC";
$result = mysqli_query($koneksi, $sql);

$pesan_status = '';
if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    $pesan_status = '✅ Pesanan berhasil ditambahkan!';
} elseif (isset($_GET['status']) && $_GET['status'] == 'diubah') {
    $pesan_status = '✏️ Pesanan berhasil diperbarui!';
} elseif (isset($_GET['status']) && $_GET['status'] == 'dihapus') {
    $pesan_status = '🗑️ Pesanan berhasil dihapus!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan Sorva Bakery</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
    /* Variabel Warna Dasar */
    :root {
        --primary-dark: #8b4513; /* Cokelat tua untuk header/teks utama */
        --primary-light: #eff0f4; /* Background body */
        --secondary-color: lightblue; /* Warna Aksen */
        --text-dark: #333;
        --font-main: 'Poppins', sans-serif;
        --table-header-bg: #8b4513;
    }

    /* Menggunakan Font Poppins */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    body {
        font-family: var(--font-main); 
        background-color: var(--primary-light); 
        color: var(--text-dark); 
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        padding: 40px 20px;
    }

    .container { 
        max-width: 1400px;
        width: 100%; 
        margin: 0 auto; 
        background: #fff; 
        padding: 30px; 
        border-radius: 12px; 
        box-shadow: 0 8px 20px rgba(0,0,0,0.1); 
    }

    h2 { 
        color: var(--primary-dark); 
        text-align: center; 
        margin-bottom: 25px; 
        font-weight: 700;
    }

    /* Styling Notifikasi/Alert */
    .alert-success { 
        background-color: #d4edda; 
        color: #155724; 
        border: 1px solid #c3e6cb;
        padding: 12px; 
        border-radius: 6px; 
        margin-bottom: 20px; 
        font-weight: 500;
    }

    /* Tombol Tambah Pesanan */
    .btn-form { 
        display: inline-block; 
        margin-bottom: 20px; 
        text-decoration: none; 
        padding: 10px 18px; 
        background-color: var(--secondary-color); 
        color: var(--primary-dark); 
        border-radius: 8px;
        font-weight: 600;
        transition: background-color 0.3s;
    }
    .btn-form:hover {
        background-color: #9bd0e8;
    }

    /* Styling Tabel */
    table { 
        width: 100%; 
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 10px; 
        overflow: hidden;
        border-radius: 10px;
    }

    th { 
        background-color: var(--table-header-bg); 
        color: white; 
        padding: 12px 15px; 
        text-align: left; 
        font-weight: 600;
    }
    
    td { 
        border: 1px solid #eee; 
        padding: 10px 15px; 
        text-align: left; 
        max-width: 250px;
        overflow-wrap: break-word;
    }

    tbody tr:nth-child(odd) { background-color: #f9f9f9; }
    tbody tr:hover { background-color: #f0f0f0; transition: background-color 0.2s; }
    
    /* === FOKUS PERBAIKAN JARAK AKSI === */
    td:last-child {
        white-space: nowrap; /* Mencegah tombol pindah baris */
        min-width: 150px; /* Menjamin kolom Aksi cukup lebar */
    }
    
    .btn-action { 
        text-decoration: none; 
        padding: 7px 10px; 
        border-radius: 5px; 
        font-size: 13px; 
        font-weight: 500;
        display: inline-block;
        transition: opacity 0.2s;
        /* Jarak yang lebih jelas antar tombol */
        margin-right: 10px; 
    }
    .btn-action:hover {
        opacity: 0.8;
    }

    .btn-edit { 
        background-color: #ffc107;
        color: var(--text-dark); 
    }

    .btn-delete { 
        background-color: #dc3545;
        color: white; 
        margin-right: 0; /* Pastikan tombol terakhir tidak memiliki margin kanan */
    }
    /* === AKHIR PERBAIKAN JARAK AKSI === */
</style>
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Pesanan Cookies 🍪</h2>
        
        <?php if ($pesan_status): ?>
            <div class="alert-success"><?php echo $pesan_status; ?></div>
        <?php endif; ?>

        <a href="formulir.php" class="btn-form">➕ Tambah Pesanan Baru</a>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Varian</th>
                        <th>Jumlah (box)</th>
                        <th>Alamat Pengiriman</th>
                        <th>Catatan</th>
                        <th>Pembayaran</th>
                        <th>Tanggal Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['id_pemesanan']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                                <td><?php echo htmlspecialchars($row['varian_cookies']); ?></td>
                                <td><?php echo $row['jumlah']; ?></td>
                                <td style="font-size: 14px;"><?php echo htmlspecialchars($row['alamat_pengiriman']); ?></td>
                                <td style="font-size: 14px;"><?php echo htmlspecialchars($row['catatan']); ?></td>
                                <td><?php echo htmlspecialchars($row['metode_pembayaran']); ?></td>
                                <td><?php echo date('d M Y, H:i', strtotime($row['tanggal_pesanan'])); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $row['id_pemesanan']; ?>" class="btn-action btn-edit">Edit</a>
                                    <a href="delete.php?id=<?php echo $row['id_pemesanan']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus pesanan ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center; font-style: italic; color: #666;">Belum ada data pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php
// Tutup koneksi
mysqli_close($koneksi);
?>