<?php
$host = "localhost";
$user = "root"; // Sesuaikan jika Anda menggunakan username lain
$pass = "";     // Sesuaikan jika Anda memiliki password
$db = "sorva_bakery"; 

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>