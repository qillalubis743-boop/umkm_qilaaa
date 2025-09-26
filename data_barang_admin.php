<?php
session_start();
include 'co.php'; // Menghubungkan ke database

// Inisialisasi jika ada yang belum login atau bukan user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit;
}

// Cek tombol submit
if (isset($_POST['tambah_barang'])) {
    $nama_produk = $_POST['nama_produk'];
    $deskripsi  = $_POST['deskripsi'];
    $jenis    = $_POST['jenis'];
    $harga       = $_POST['harga'];

    // Upload gambar jika ada
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
		$namaFile = time() . "_" . $_FILES['gambar']['name'];
		$target   = "uploads/" . $namaFile;
		move_uploaded_file($_FILES['gambar']['tmp_name'], $target);

	// Simpan path lengkap ke database (uploads/nama_file.jpg)
	$gambar = "uploads/" . $namaFile;

	$sql = "INSERT INTO tb_produk (nama_produk, deskripsi, jenis, harga, gambar) 
			VALUES ('$nama_produk', '$deskripsi', '$jenis', '$harga', '$gambar')";
	}
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='data_barang_admin.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}


?>


<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>Administrator Page</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="assets/vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="assets/src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="assets/src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/styles/style.css">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
<body>
<!-- Navbar -->
<div class="header">
		<div class="header-left">
			<div class="menu-icon dw dw-menu"></div>
			<div class="search-toggle-icon dw dw-search2" data-toggle="header_search"></div>
			<div class="header-search">
				
			</div>
		</div>
		<div class="header-right">
			<div class="user-info-dropdown mt-2">
				<div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
						<span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
					</a>
					<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
						<a class="dropdown-item" href="login.php"><i class="dw dw-logout"></i> Log Out</a>
					</div>
				</div>
			</div>
		</div>
	</div>

<!-- Sidebar -->
<div class="left-side-bar">
		<div class="brand-logo">
			<a href="">
                <h5  class="ms-4" style="color: #fff; ">Administrator</h5>
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">
					<li class="dropdown">
						<a href="dashboard_admin.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-house-1"></span><span class="mtext">Dashboard</span>
						</a>
					</li>
		
					<li class="dropdown">
						<a href="data_barang_admin.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-library"></span><span class="mtext">Produk</span>
						</a>
					</li>

					<li>
						<a href="invoice_admin.php" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-invoice"></span><span class="mtext">Invoice</span>
						</a>
					</li>
					
				</ul>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>

<div class="mobile-menu-overlay"></div>

	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
 
				
          <!-- Simple Datatable start -->
        <div class="card-box mb-30 row">
			<div class="pd-20 col-md-6 col-sm-12">
				<h4 class="text-blue h4">Table Produk</h4>
			</div>
            <div class="pd-20 col-md-6 col-sm-12 text-right">
				<div class="dropdown">
            <button class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Tambah Produk</button>
			</div>
		</div>
		<div class="pb-20">
			<table class="table table-striped hover nowrap">
				<thead>
					<tr>
                        <th>#</th>
						<th>Nama Produk</th>
						<th>Deskripsi</th>
						<th>Kategori</th>
						<th>Harga</th>
						<th class="datatable-nosort">Aksi</th>
					</tr>
				</thead>

				<tbody> 
                    <?php    
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tb_produk");
                    while ($row = mysqli_fetch_assoc($query)) {   ?> 
				    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama_produk']; ?></td>
                        <td><?= $row['deskripsi']; ?></td>
                        <td><?= $row['jenis']; ?></td>
                        <td><?= $row['harga']; ?></td>

						<td>
							<div class="dropdown">
								<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
								<i class="dw dw-more"></i></a>
								<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                                    <div class="dropdown-item"><i class="dw dw-eye"></i><a href="detail_barang_admin.php?id=<?= $row['id_produk']; ?>">View</a></div>
                                    <div class="dropdown-item"><i class="dw dw-edit2"></i><a href="edit_barang_admin.php?id=<?= $row['id_produk']; ?>">Edit</a></div>
                                    <div class="dropdown-item"><i class="dw dw-delete-3"></i><a href="hapus_barang_admin.php?id=<?= $row['id_produk']; ?>" 
       								onclick="return confirm('Yakin ingin menghapus produk ini?')">Delete</a></div>
								</div>
							</div>
						</td>
					</tr>
                    <?php }?>
                </tbody>
            </table>
		</div>
	</div>
</div>
        

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Barang</h1>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post" enctype="multipart/form-data">

        <div  class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_produk" class="form-control">
        </div>

        <div  class="form-group">
            <label>Deskripsi</label>
            <input type="text" name="deskripsi" class="form-control">
        </div>

        <div  class="form-group">
            <label>Kategori</label>
           <select class="form-control" name="jenis">
            <option>Makanan</option>
            <option>Minuman</option>
           </select>
        </div>
        
        <div  class="form-group">
            <label>Harga</label>
            <input type="text" name="harga" class="form-control">
        </div>
        

        <div class="form-group">
            <label>Gambar Produk</label>
            <input type="File" name="gambar" class="form-control" required>
        </div>

        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
        <button type="submit" class="ms-3 btn btn-primary" name="tambah_barang">Simpan</button>
      </div>

    </form>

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