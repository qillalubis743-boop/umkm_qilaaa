<?php
session_start();
include 'co.php'; // Koneksi database

if (isset($_POST['pesan'])) {
    $nama    = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];

    // Ambil tanggal sekarang
    $tgl_pesan   = date("Y-m-d");
    // Tambah 2 hari untuk batas bayar
    $batas_bayar = date("Y-m-d", strtotime("+2 days", strtotime($tgl_pesan)));

    // Query insert ke tb_transaksi
    $query = "INSERT INTO tb_transaksi (nama, alamat, no_tlp, tgl_pesan, batas_bayar) 
              VALUES ('$nama', '$alamat', '$no_telp', '$tgl_pesan', '$batas_bayar')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Ambil ID transaksi terakhir
        $id_transaksi = mysqli_insert_id($conn);

        // Simpan detail transaksi (barang dari keranjang)
        if (isset($_SESSION['keranjang'])) {
            foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                // Ambil harga produk dari tb_produk
                $produk = mysqli_query($conn, "SELECT harga FROM tb_produk WHERE id_produk='$id_produk'");
                $row = mysqli_fetch_assoc($produk);
                $harga = $row['harga'];
                $subtotal = $harga * $jumlah;

                // Insert ke tb_transaksi_detail
                mysqli_query($conn, "INSERT INTO tb_transaksi_detail (id_transaksi, id_produk, jumlah, harga, subtotal) 
                                     VALUES ('$id_transaksi', '$id_produk', '$jumlah', '$harga', '$subtotal')");
            }
        }

        // Kosongkan keranjang & total harga
        unset($_SESSION['keranjang']);
        unset($_SESSION['total_harga']);

        echo "<script>alert('Pesanan berhasil dibuat!'); window.location='home.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat memproses pesanan.');</script>";
    }
}

// Cek apakah total harga ada
if (isset($_SESSION['total_harga'])) {
    $total = $_SESSION['total_harga'];
} else {
    $total = 0;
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
                <h2>DaPuR EnAk</h2>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
               <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
               <div class="navbar-nav ">
                 <a class="nav-link" href="home.php">Home</a>
                 <a class="nav-link" href="food.php">Food</a>
                <li class="nav-item dropdown sign1 akun">
                  <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
                  <ul class="dropdown-menu sign2 text-center" aria-labelledby="navbarDropdown">
                    <a class="nav-link dropdown-item " href="logout.php">Logout</a>                
                  </ul>
                </li>
                </div>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Pembayaran -->
    <div class="row container mx-auto py-5 my-5 services justify-content-center">
    <div class="col-8 my-2">
    <?php
        if (isset($_SESSION['total_harga'])) {
            echo "<h3>Pembayaran</h3>";
            echo "<p>Total Harga Keseluruhan: Rp. " . number_format($_SESSION['total_harga'], 0, ',', '.') . "</p>";
        } else {
            echo "<p>Tidak ada total harga.</p>";
        }
    ?>

          
<form method="post" action="">
    <div class="form-group">
        <label class="mt-3">Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Nama Lengkap Anda" class="form-control" required>
    </div>

    <div class="form-group">
        <label class="mt-3">Alamat Lengkap</label>
        <input type="text" name="alamat" placeholder="Alamat Lengkap Anda" class="form-control" required>
    </div>

    <div class="form-group mb-3">
        <label class="mt-3">Nomor Telepon</label>
        <input type="text" name="no_telp" placeholder="Nomor Telepon Anda" class="form-control" required>
    </div>

    <div align="right">
        <a class="btn btn-md order3 ms-3" href="cart-details.php">Kembali</a>
        <button type="submit" class="btn btn-md order3 ms-3" name="pesan">Pesan</button>
    </div>
</form>

        
    </div>  
</div>
<!-- End of pembayaran -->



</div>

<!-- Bootstrap JS -->
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    </body>
</html>