<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "umkm_qilala";
// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if ($conn) {

}else if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>