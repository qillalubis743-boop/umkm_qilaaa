<?php
session_start();
include 'co.php';

// Inisialisasi jika ada yang belum login atau bukan user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit;
}

$id_transaksi = $_GET['id']; // id transaksi dari URL

// Ambil data transaksi utama
$q_transaksi = mysqli_query($conn, "SELECT * FROM tb_transaksi WHERE id = '$id_transaksi'");
$transaksi = mysqli_fetch_assoc($q_transaksi);

// Ambil detail produk
$q_detail = mysqli_query($conn, "
	SELECT d.jumlah, d.harga, d.subtotal, p.nama_produk
	FROM tb_transaksi_detail d
	JOIN tb_produk p ON d.id_produk = p.id_produk
	WHERE d.id_transaksi = '$id_transaksi'

");

// Hitung total
$total = 0;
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
                <div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Invoice</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard_admin.php">Dashboard</a></li>
									<li class="breadcrumb-item active" aria-current="page">Invoice Detail</li>
								</ol>
							</nav>
						</div>
					</div>
				</div>
				
                <!-- Invoice Detail  -->
				<div class="invoice-wrap">
					<div class="invoice-box">
						<div class="invoice-header">
						</div>
						<h4 class="text-center mb-30 weight-600">INVOICE</h4>
						<div class="row pb-30">
							<div class="col-md-6">
								<h5 class="mb-15"><?= $transaksi['nama']; ?></h5>
								<p class="font-14 mb-5">Date Issued: <strong class="weight-600"><?= $transaksi['tgl_pesan']; ?></strong></p>
								<p class="font-14 mb-5">Invoice No: <strong class="weight-600"><?= $transaksi['id']; ?></strong></p>
							</div>
							<div class="col-md-6">
								<div class="text-right">
									<p class="font-14 mb-5"><?= $transaksi['nama']; ?></strong></p>
									<p class="font-14 mb-5"><?= $transaksi['alamat']; ?></p>
								</div>
							</div>
						</div>
						<div class="invoice-desc pb-30">
							<div class="invoice-desc-head clearfix">
								<div class="invoice-sub">Product Name</div>
								<div class="invoice-rate">Order Total</div>
								<div class="invoice-hours">Unit Price</div>
								<div class="invoice-subtotal">Subtotal</div>
							</div>
							<div class="invoice-desc-body">
								<ul>
									<?php while($row = mysqli_fetch_assoc($q_detail)): ?>
									<li class="clearfix">
										<div class="invoice-sub"><?= $row['nama_produk']; ?></div>
										<div class="invoice-rate"><?= $row['jumlah']; ?></div>
										<div class="invoice-hours"><?= number_format($row['harga']); ?></div>
										<div class="invoice-subtotal"><span class="weight-600"><?= number_format($row['subtotal']); ?></span></div>
									</li>
									<?php $total += $row['subtotal']; ?>   
									<?php endwhile; ?>
								</ul>
							</div>
							<div class="invoice-desc-footer">
								<div class="invoice-desc-head clearfix">
									<div class="invoice-rate">Due By</div>
									<div class="invoice-subtotal">Total Due</div>
								</div>
								<div class="invoice-desc-body">
									<ul>
										<li class="clearfix">
											<div class="invoice-rate font-18 weight-600"><?= $transaksi['batas_bayar']; ?></div>
											<div class="invoice-subtotal"><span class="weight-600 font-20 text-danger"><?= number_format($total); ?></span></div>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<h4 class="text-center pb-20">Thank You!!</h4>
					</div>
				</div>
			</div>
			<div class="footer-wrap pd-20 mb-20">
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