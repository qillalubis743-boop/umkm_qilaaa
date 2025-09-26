<?php
session_start();
include 'co.php'; // Menghubungkan ke database

// Menghapus item dari keranjang
if (isset($_POST['remove_from_cart'])) {
    $id_produk = $_POST['id_produk'];

    // Cek apakah produk ada di keranjang
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $jumlah_produk = $_SESSION['keranjang'][$id_produk];

        // Hapus produk dari keranjang
        unset($_SESSION['keranjang'][$id_produk]);

        if ($jumlah_produk == 1) {
            header("Location: cart-details.php");
            exit();
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DaPuReNak</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  
    <!-- My CSS -->
    <link rel="stylesheet" href="assets/css/home.css">

    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />

</head> 

<div class="wrapper-hero">
    <!-- Start Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm p-2 mb-5">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <h2>DaPuR EnAK</h2>
            </a>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->
     


    <!-- Section Services -->
<div class="row container mx-auto py-5 my-5 services justify-content-center">
        <div class="col-12 mt-2">
          <!-- <h4>Our Food</h4> -->
          <h3 align="left"><b>Keranjang Belanja</b></h3>
        </div>
        

        <table class="content-table1 table-hover table-striped table-hover table">
          <thead>
          <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
          </thead>

          <tbody>
            <?php 
                $no = 1;
                $total_keranjang = 0; // Inisialisasi total keranjang
                foreach ($_SESSION['keranjang'] as $id_produk => $jumlah): 
                    // Ambil nama produk dari database
                    $stmt = $conn->prepare("SELECT nama_produk, harga FROM tb_produk WHERE id_produk = ?");
                    $stmt->bind_param("i", $id_produk);
                    $stmt->execute();
                    $result_produk = $stmt->get_result();
            
                    if ($result_produk->num_rows > 0) {
                        $produk = $result_produk->fetch_assoc();
                        $subtotal = $produk['harga'] * $jumlah; // Hitung subtotal
                        $total_keranjang += $subtotal; // Tambahkan ke total keranjang
                    } else {
                        continue; // Jika produk tidak ditemukan, lanjutkan ke iterasi berikutnya
                    }
            ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($produk['nama_produk']); ?></td>
                    <td><?php echo $jumlah; ?></td>
                    <td>Rp. <?php echo number_format($produk['harga'] * $jumlah, 0, ',', '.'); ?></td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($id_produk); ?>">
                            <button type="submit" name="remove_from_cart">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total Keseluruhan:</strong></td>
                    <td colspan="2">Rp. <?php echo number_format($total_keranjang, 0, ',', '.'); ?></td> <!-- Tampilkan total keranjang -->
                </tr>
            </tbody>
        </table>

        <?php $_SESSION['total_harga'] = $total_keranjang; ?> <!-- simpan total ke session -->

        <div align="right">
            <a class="btn btn-md order3 ms-3" href="home.php">Lanjutkan Belanja</a>
            <a class="btn btn-md order3 ms-3" href="pembayaran.php">Pembayaran</a>
        </div>
        
        
    </div>  
</div>
<!-- End Section Services -->
</div>

<!-- Bootstrap JS -->
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    </body>
</html>