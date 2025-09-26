<?php
session_start();
include 'co.php';

// Cek login
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// Ambil data transaksi berdasarkan user
$sql_transaksi = "
    SELECT t.id, t.nama, t.alamat, t.no_tlp, t.tgl_pesan
    FROM tb_transaksi t
    WHERE t.username = '$username'
    ORDER BY t.id DESC
";
$result_transaksi = mysqli_query($conn, $sql_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Transaksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Riwayat Transaksi - <?php echo htmlspecialchars($username); ?></h2>

  <?php
$result_transaksi = mysqli_query($conn, $sql_transaksi);

if (!$result_transaksi) {
    die("Query error: " . mysqli_error($conn));
}
?>

<?php if (mysqli_num_rows($result_transaksi) > 0): ?>
    <?php while ($transaksi = mysqli_fetch_assoc($result_transaksi)): ?>
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
          <strong>ID Transaksi:</strong> <?php echo $transaksi['id']; ?> |
          <strong>Tanggal:</strong> <?php echo $transaksi['tgl_pesan']; ?>
        </div>
        <div class="card-body">
          <p><strong>Nama:</strong> <?php echo $transaksi['nama']; ?></p>
          <p><strong>Alamat:</strong> <?php echo $transaksi['alamat']; ?></p>
          <p><strong>No. Telp:</strong> <?php echo $transaksi['no_tlp']; ?></p>

          <h5>Detail Produk</h5>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $id_transaksi = $transaksi['id'];
              $sql_detail = "
                SELECT p.nama_produk, d.jumlah, d.harga, d.subtotal
                FROM tb_transaksi_detail d
                JOIN tb_produk p ON d.id_produk = p.id_produk
                WHERE d.id_transaksi = '$id_transaksi'
              ";
              $result_detail = mysqli_query($conn, $sql_detail);
              $total = 0;
              while ($detail = mysqli_fetch_assoc($result_detail)):
                $total += $detail['subtotal'];
              ?>
                <tr>
                  <td><?php echo $detail['nama_produk']; ?></td>
                  <td><?php echo $detail['jumlah']; ?></td>
                  <td>Rp <?php echo number_format($detail['harga'], 0, ',', '.'); ?></td>
                  <td>Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                </tr>
              <?php endwhile; ?>
              <tr>
                <td colspan="3" class="text-end"><strong>Total Keseluruhan</strong></td>
                <td><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="alert alert-info">Belum ada riwayat transaksi.</div>
<?php endif; ?>

</div>
</body>
</html>