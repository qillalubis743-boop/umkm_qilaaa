<?php
session_start();
include 'co.php';

// Pastikan hanya admin
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit;
}

// Pastikan ada ID produk
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);

// Ambil data produk dulu untuk hapus file gambar
$query = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id_produk = $id");
$produk = mysqli_fetch_assoc($query);

if ($produk) {
    // Jika ada gambar, hapus dari folder
    if (!empty($produk['gambar']) && file_exists($produk['gambar'])) {
        unlink($produk['gambar']);
    }

    // Hapus dari database
    $delete = mysqli_query($conn, "DELETE FROM tb_produk WHERE id_produk = $id");

    if ($delete) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location='data_barang_admin.php';</script>";
    } else {
        echo "Gagal menghapus produk: " . mysqli_error($conn);
    }
} else {
    echo "Produk tidak ditemukan.";
}
?>
