<?php
session_start();
include 'co.php'; // Menghubungkan ke database

// Inisialisasi jika ada yang belum login atau bukan user
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 1) {
    header("Location: login.php");
    exit;
}

// Query data transaksi
$sql = "SELECT * FROM tb_transaksi"; 
$result = mysqli_query($conn, $sql);

// Debug jika query gagal
if (!$result) {
    die("Query error: " . mysqli_error($conn));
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
						<span class="user-name"></span>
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
						<h4 class="text-blue h4">Invoice Table</h4>
					</div>
                    <div class="pd-20 col-md-6 col-sm-12 text-right">
					</div>
					<div class="pb-20">
						<table class="table table-striped hover nowrap">
							<thead>
								<tr>
                                    <th>#</th>
                                    <th>Nama Customer</th>
									<th>Alamat</th>
									<th>No Telepon</th>
									<th>Tanggal Pembelian</th>
									<th>Batas Pembayaran</th>
									<th class="datatable-nosort">Aksi</th>
								</tr>
							</thead>
							<tbody>
							<?php 
							$no = 1;
							while ($row = mysqli_fetch_assoc($result)) { ?>
								<tr>
									<td><?= $no++; ?></td>
									<td><?= htmlspecialchars($row['nama']); ?></td>
									<td><?= htmlspecialchars($row['alamat']); ?></td>
									<td><?= htmlspecialchars($row['no_tlp']); ?></td>
									<td><?= htmlspecialchars($row['tgl_pesan']); ?></td>
									<td><?= htmlspecialchars($row['batas_bayar']); ?></td>
									<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" 
											href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<div class="dropdown-item">
													<i class="dw dw-eye"></i>
													<a href="detail_invoice_admin.php?id=<?php echo $row['id']; ?>">Detail</a>
												</div>
												<div class="dropdown-item">
													<i class="dw dw-delete-3"></i>
													<a href="hapus_invoice_admin.php?id=<?= $row['id']; ?>" 
													onclick="return confirm('Yakin ingin hapus invoice ini?')" >Hapus</a>
												</div>
											</div>
										</div>
									</td>
								</tr>
							<?php } ?>
							</tbody>
                        </table>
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