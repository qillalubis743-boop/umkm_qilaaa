<?php
include 'co.php';

if (isset($_GET['id'])) {
    $id_transaksi = $_GET['id'];

    // Hapus detail dulu
    $delete_detail = mysqli_query($conn, "DELETE FROM tb_transaksi_detail WHERE id_transaksi = '$id_transaksi'");

    // Hapus data transaksi utama
    $delete_transaksi = mysqli_query($conn, "DELETE FROM tb_transaksi WHERE id = '$id_transaksi'");

    if ($delete_transaksi) {
        echo "<script>alert('Invoice berhasil dihapus!'); window.location='invoice_admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus invoice: " . mysqli_error($conn) . "'); window.location='invoice_admin.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location='invoice_admin.php';</script>";
}
?>
