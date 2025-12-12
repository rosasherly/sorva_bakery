<?php
include 'koneksi.php';

if (isset($_GET['id'])) {

    // Menggunakan nama kolom id_pemesanan
    $id_hapus = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Query DELETE menggunakan id_pemesanan
    $sql_hapus = "DELETE FROM pemesanan WHERE id_pemesanan='$id_hapus'";

    if (mysqli_query($koneksi, $sql_hapus)) {
        header("Location: data.php?status=dihapus");
        exit;
    } else {
        header("Location: data.php?status=gagal_hapus&error=" . urlencode(mysqli_error($koneksi)));
        exit;
    }

} else {
    header("Location: data.php");
    exit;
}

mysqli_close($koneksi);
?>