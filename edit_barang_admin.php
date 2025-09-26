<?php
session_start();
include 'co.php';

// Cek login dan role
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit;
}

// Pastikan ada ID
if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan.");
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tb_produk WHERE id_produk='$id'");
$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    die("Produk tidak ditemukan.");
}


// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $jenis       = mysqli_real_escape_string($conn, $_POST['jenis']);
    $harga       = mysqli_real_escape_string($conn, $_POST['harga']);
    
// Upload foto baru (opsional)
$gambar = $produk['gambar']; // default gambar lama
if (!empty($_FILES['gambar']['name'])) {
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES['gambar']['name']);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
        $gambar = $target_file; // simpan path lengkap
    }
}


    $update = mysqli_query($conn, "UPDATE tb_produk SET 
            nama_produk = '$nama_produk',
            deskripsi   = '$deskripsi',
            jenis       = '$jenis',
            harga       = '$harga',
            gambar      = '$gambar'
            WHERE id_produk = $id");


    if ($update) {
    echo "<script>alert('Data berhasil diperbarui!'); window.location='data_barang_admin.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Produk - Administrator</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendors/styles/core.css">
    <link rel="stylesheet" type="text/css" href="assets/vendors/styles/icon-font.min.css">
    <link rel="stylesheet" type="text/css" href="assets/vendors/styles/style.css">
</head>
<body>
<!-- Navbar -->
<div class="header">
    <div class="header-left">
        <div class="menu-icon dw dw-menu"></div>
    </div>
    <div class="header-right">
        <div class="user-info-dropdown mt-2">
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                    <a class="dropdown-item" href="logout.php"><i class="dw dw-logout"></i> Log Out</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sidebar -->
<div class="left-side-bar">
    <div class="brand-logo">
        <a href=""><h5 class="ms-4" style="color: #fff;">Administrator</h5></a>
    </div>
    <div class="menu-block customscroll">
        <div class="sidebar-menu">
            <ul id="accordion-menu">
                <li><a href="dashboard_admin.php" class="dropdown-toggle no-arrow"><span class="micon dw dw-house-1"></span><span class="mtext">Dashboard</span></a></li>
                <li><a href="data_barang_admin.php" class="dropdown-toggle no-arrow"><span class="micon dw dw-library"></span><span class="mtext">Produk</span></a></li>
                <li><a href="invoice_admin.php" class="dropdown-toggle no-arrow"><span class="micon dw dw-invoice"></span><span class="mtext">Invoice</span></a></li>
            </ul>
        </div>
    </div>
</div>
<div class="mobile-menu-overlay"></div>

<!-- Content -->
<div class="main-container">
    <div class="pd-ltr-20 xs-pd-20-10">
        <div class="min-height-200px">
            <div class="page-header">
                <div class="title">
                    <h4>Edit Produk</h4>
                </div>
            </div>
            <div class="pd-20 card-box mb-30">
                <h4 class="text-blue h4 mb-30">Edit Detail Produk</h4>
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Nama Produk</label>
                        <div class="col-sm-10">
                            <input type="text" name="nama_produk" class="form-control" value="<?php echo $produk['nama_produk']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Keterangan</label>
                        <div class="col-sm-10">
                            <input type="text" name="deskripsi" class="form-control" value="<?php echo $produk['deskripsi']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Kategori</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="jenis">
                                <option value="Makanan" <?php echo ($produk['jenis'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                                <option value="Minuman" <?php echo ($produk['jenis'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Harga</label>
                        <div class="col-sm-10">
                            <input type="number" name="harga" class="form-control" value="<?php echo $produk['harga']; ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Foto</label>
                        <div class="col-sm-10">
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <small class="text-danger">Kosongkan jika tidak ingin mengganti foto.</small><br>
                        </div>
                    </div>
                    <div class="text-right">
                        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                        <a href="data_barang_admin.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- js -->
	<script src="assets/vendors/scripts/core.js"></script>
	<script src="assets/vendors/scripts/script.min.js"></script>
	<script src="assets/vendors/scripts/process.js"></script>
	<script src="assets/vendors/scripts/layout-settings.js"></script>
	<script src="assets/src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="assets/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="assets/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="assets/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="assets/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="assets/vendors/scripts/dashboard.js"></script>
</body>
</html>
