<?php
session_start();
include 'co.php'; // Menghubungkan ke database

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Menambahkan produk ke keranjang
if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['username'])) {
        echo json_encode(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu untuk melakukan pembelian.']);
        exit;
    }

    $id_produk = $_POST['id_produk'];
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 1; // Default ke 1 jika tidak ada

    // Tambahkan produk ke keranjang
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += $jumlah; // Tambahkan jumlah
    } else {
        $_SESSION['keranjang'][$id_produk] = $jumlah; // Tambah produk baru
    }
}

// Ambil kategori dari URL jika ada
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'all';

// Ambil kata kunci dari input pencarian
$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';

// Mengambil produk dari database berdasarkan kategori dan keyword
if ($kategori == 'all') {
    if (!empty($keyword)) {
        $sql = "SELECT * FROM tb_produk WHERE nama_produk LIKE '%$keyword%'";
    } else {
        $sql = "SELECT * FROM tb_produk";
    }
} else {
    if (!empty($keyword)) {
        $sql = "SELECT * FROM tb_produk WHERE jenis = '$kategori' AND nama_produk LIKE '%$keyword%'";
    } else {
        $sql = "SELECT * FROM tb_produk WHERE jenis = '$kategori'";
    }
}
$result = $conn->query($sql);

// Hitung total produk dalam keranjang
$total_produk = array_sum($_SESSION['keranjang']);

// Cek apakah ada produk yang ditemukan
$produk_ditemukan = $result->num_rows > 0;


// Hitung total produk dalam keranjang
$total_produk = array_sum($_SESSION['keranjang']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DaPuR EnAk</title>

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
<body>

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
                <li class="nav-item">
                    <a class="nav-link position-relative" href="cart-details.php" id="cartIcon">
                    <i class="fas fa-shopping-cart"></i>
                        <?php if ($total_produk > 0): ?>
                            <span class="jumlah-produk"><?php echo $total_produk; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
              
                </div>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->
     
</div>

<!-- Section Services -->
<div class="row container mx-auto py-5 my-5 services justify-content-center">
        <div class="col-6 text-center my-2">
          <h1><b>Our Food</b></h1>
          <form action="" method="post">
    <div class="input-group ms-2 mb-3 mt-4">
        <input type="text" class="form-control" placeholder="Cari Menu..." name="keyword" value="<?php echo htmlspecialchars($keyword); ?>">
    </div>
</form>
        </div>

        <table class="content-table table-hover">
          <thead>
          <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Nama Menu</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Order</th>
          </tr>
          </thead>

          <?php 
$no = 1;
if ($produk_ditemukan): 
    while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td>
                <img src="<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['nama_produk']); ?>" height="70px" width="70px" alt="Produk">
            </td>
            <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
            <td>Rp. <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
            <td>
                <form action="" class="sub" method="post">
                    <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($row['id_produk']); ?>">
                    <input type="number" name="jumlah" value="1" min="1" id="jumlah-<?php echo htmlspecialchars($row['id_produk']); ?>">
                </form>
            </td>
            <td>
                <form action="" method="post">
                    <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($row['id_produk']); ?>">
                    <input type="hidden" name="jumlah" value="1" id="hidden-jumlah-<?php echo htmlspecialchars($row['id_produk']); ?>">
                    <button class="mt-2 btn btn-sm order2" type="submit" name="add_to_cart" onclick="setJumlah(<?php echo htmlspecialchars($row['id_produk']); ?>)">Order</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="text-center">Produk tidak ditemukan.</td>
    </tr>
<?php endif; ?>
</tbody>
          
        </table>
    </div>  
    </section>
</div>
     <!--End Section -->
</div>

<script>
function setJumlah(id_produk) {
    var jumlah = document.getElementById('jumlah-' + id_produk).value;
    document.getElementById('hidden-jumlah-' + id_produk).value = jumlah;
}

document.getElementById('cartIcon').addEventListener('click', function(event) {
    <?php if ($total_produk == 0): ?>
        event.preventDefault(); // Mencegah navigasi ke halaman keranjang
        alert('Keranjang Anda masih kosong!'); // Menampilkan notifikasi
    <?php endif; ?>
});
</script>
</div>
     <!--End Sectio -->
</div>

<!-- Footer -->
<div class="mx-auto footer">
      <div class="text-center">
        <footer>
          <p>Copyright &copy; DaPuR EnAk 2024</p>
        </footer>
      </div>
</div>
<!-- End Footer -->


<!-- Bootstrap JS -->
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
