<?php
session_start();
include 'co.php'; // Menghubungkan ke database

// Inisialisasi jika ada yang belum login atau bukan user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: login.php");
    exit;
}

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
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

    // Tambahkan produk ke keranjang
    if (isset($_SESSION['keranjang'][$id_produk])) {
        $_SESSION['keranjang'][$id_produk] += $qty; 
    } else {
        $_SESSION['keranjang'][$id_produk] = $qty; 
    }
}

// Ambil kategori dari URL jika ada
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'all';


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
<body>

<div class="wrapper-hero">
    <!-- Start Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm ">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <h2>DaPuR EnAk</h2>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
               <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
               <div class="navbar-nav ">
               <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
               <li class="nav-item"><a class="nav-link" href="food.php">Food</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <li class="nav-item"><a class="nav-link" href="history.php">Riwayat</a></li>
            
                </div>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->
     


    <!-- Hero -->
    <section id="beranda">
        <div class="row mx-auto hero" style="display: flex;justify-content: center;">
             <div class="col-lg-7 my-5 image1" >
                <img src="assets/image/urp.png" class="img-fluid" alt="">
            </div>
            <div class="col-lg-5 align-self-center text1">
                <h5>Kuliner Nusantara</h5>
                <h1 class="mb-3 mt-2">Bangun Negeri,<br> dengan Nasi<br> Urap 1 Porsi</h1>
                 <h5 class="inform mb-4">Untuk pemesanan atau order hanya bisa di lakukan di sekitaran Kecamatan Galang Kab Deli Serdang.</h5>
                <a href="food.php" class="btn btn1 tombol-primary pesan">Order Now</a>
            </div>
        </div>
    </section>
    <!-- End Hero -->
</div>

<!-- Section Services -->


        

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
