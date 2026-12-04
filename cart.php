<?php
include 'koneksi.php';
session_start();

// $cek2 = $data->query("SELECT * FROM chekout");
// while ($row2 = $cek2->fetchArray(SQLITE3_ASSOC)) {
//     echo $row2['user_id'] . ".";
//     echo $row2['total'] . ", <br>";
// }

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}

$id_user = $_SESSION['id_user'];

$cek = $data->query("SELECT chekout.*, barang.* FROM chekout
    JOIN barang ON chekout.barang_id = barang.id_barang
    WHERE user_chekout_id = '$id_user' AND status = 'Belum Dipesan' OR status = 'Siap Dipesan'
    ORDER BY id_chekout DESC
");
$cek2 = $data->query("SELECT count(*) FROM chekout
    WHERE user_chekout_id = '$id_user'
    AND status = 'Belum Dipesan' OR status = 'Siap Dipesan'
");
$row2 = $cek2->fetchArray();
$cek6 = $data->query("SELECT * FROM user WHERE id_user = 8");

if (isset($_POST['remove'])) {
    $id_barang = $_POST['id_chekout'];
    $jumlah = $_POST['jumlah'];
    $barang_id = $_POST['barang_id'];
    $data->exec("PRAGMA foreign_keys = OFF");
    $data->exec("DELETE FROM chekout WHERE id_chekout = '$id_barang'");
    $data->exec("UPDATE barang SET stok = stok + '$jumlah' WHERE id_barang = '$barang_id'");
}

$ada = false;
$total = 0;

if (isset($_POST['checkout'])) {
    $total2 = $_POST['total_harga'];
    $total3 = $_POST['total'];
    $data->exec("PRAGMA foreign_keys = OFF");
    $data->exec("UPDATE chekout SET total_harga = '$total2', status = 'Siap Dipesan' WHERE user_chekout_id = '$id_user'");
    header("location:checkout.php");
} else {
    $data->exec("PRAGMA foreign_keys = ON");
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location:index.php");
}
    
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Thrift - Store</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <!-- <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description"> -->

    <!-- Favicon -->
    <link href="img/0.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row bg-secondary py-1 px-xl-5">
    <div class="col-lg-6 d-none d-lg-block">
        <div class="d-inline-flex align-items-center h-100">
            <a class="text-body" href="">Contact</a>
            <span class="text-muted px-2">|</span>
            <a class="text-body" href="">Help</a>
            <span class="text-muted px-2">|</span>
            <?php if (isset($_SESSION['role'])) { ?>
            <?php if ($_SESSION['role'] == 'Penjual') { ?>
            <a class="text-body" href="admin.php">Toko Saya</a>
            <?php } else if ($_SESSION['role'] == 'User') { ?>
            <a class="text-body" href="jual.php">Mulai Jualan</a>
            <?php } else if (!isset($_SESSION['id_user'])) { ?>
            <a class="text-body" href="login.php" onclick="return confirm('Anda harus login terlebih dahulu')">Mulai Jualan</a>
            <?php } else if ($_SESSION['role'] == 'Admin') { ?>
            <a class="text-body" href="admin.php">Halaman Admin</a>
            <?php } else { ?>
            <a class="text-body" href="jual.php">Mulai Jualan</a>
            <?php }} ?>
        </div>
    </div>
    <div class="col-lg-6 text-center text-lg-right">
        <div class="d-inline-flex align-items-center">
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">My Account</button>
                <?php if (!isset($_SESSION['username'])) { ?>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="login.php">Login</a>
                    <a class="dropdown-item" href="register.php">Daftar</a>
                </div>
                <?php } ?>
                <?php if (isset($_SESSION['username'])) { ?>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item">Selamat datang <b><?= $_SESSION['nama_pengguna'] ?></b></span>
                    <?php if ($_SESSION['role'] == 'User') { ?>
                    <a class="dropdown-item" href="jual.php">-> Mulai Jualan</a>
                    <?php } else if ($_SESSION['role'] == 'Penjual') { ?>
                    <a class="dropdown-item" href="admin.php">-> Toko Saya</a>
                    <?php } else if ($_SESSION['role'] == 'Admin') { ?>
                    <a class="dropdown-item" href="admin.php">-> Halaman Admin</a>
                    <?php } ?>
                    <!-- <a class="dropdown-item" href="logout.php" onclick="return confirm('Yakin ingin keluar?')" style="color: red">Logout</a> -->
                    <form method="post">
                        <button class="dropdown-item" name="logout" onclick="return confirm('Yakin Ingin Keluar?')" style="color: red">-> Logout</button>
                    </form>
                </div>
                <?php } ?>
            </div>
        </div>

        <div class="d-inline-flex align-items-center d-block d-lg-none">
            <a href="cart.php" class="btn px-0 ml-2">
                <i class="fas fa-shopping-cart text-dark"></i>
                <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;"><?= $row2['count(*)'] ?></span>
            </a>
        </div>
    </div>
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                <a href="index.php" class="text-decoration-none">
                    <span class="h1 text-uppercase text-primary bg-dark px-2">Thrift</span>
                    <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">Store</span>
                </a>
            </div>
            <div class="col-lg-4 col-6 text-left">
                <form action="shop.php" method="get">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for products" name="q">
                        <div class="input-group-append">
                            <span class="input-group-text bg-transparent text-primary" name="search">
                                <i class="fa fa-search"></i>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 col-6 text-right">
                <?php while ($row6 = $cek6->fetchArray()) { ?>
                    <?php $format = substr($row6['no'], 0, 3) . '-' . substr($row6['no'], 3, 4) . '-' . substr($row6['no'], 7); ?>
                    <p class="m-0">Customer Service</p>
                    <h5 class="m-0">+62 <?= $format ?></h5>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid bg-dark mb-30">
        <div class="row px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
                <a class="btn d-flex align-items-center justify-content-between bg-primary w-100" data-toggle="collapse" href="#navbar-vertical" style="height: 65px; padding: 0 30px;">
                    <h6 class="text-dark m-0"><i class="fa fa-bars mr-2"></i>Kategori</h6>
                    <i class="fa fa-angle-down text-dark"></i>
                </a>
                <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 bg-light" id="navbar-vertical" style="width: calc(100% - 30px); z-index: 999;">
                    <div class="navbar-nav w-100">
                        <div class="nav-item dropdown dropright">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pakaian <i class="fa fa-angle-right float-right mt-1"></i></a>
                            <div class="dropdown-menu position-absolute rounded-0 border-0 m-0">
                                <a href="shop.php?kategori2=Pria" class="dropdown-item">Pakaian Pria</a>
                                <a href="shop.php?kategori2=Wanita" class="dropdown-item">Pakaian Wanita</a>
                                <a href="shop.php?kategori2=Anak" class="dropdown-item">Pakaian Anak Anak</a>
                            </div>
                        </div>
                        <a href="shop.php?kategori2=Perabotan" class="nav-item nav-link">Perabotan</a>
                        <a href="shop.php?kategori2=Elektronik" class="nav-item nav-link">Elektronik</a>
                        <a href="shop.php?kategori2=Tas" class="nav-item nav-link">Tas</a>
                    </div>
                </nav>
            </div>
            <div class="col-lg-9">
                <div id="konten-hp" style="display: none; margin-top: 12px; margin-left: 0; width: 100%">
                		<form action="shop.php" method="get">
                    		<div class="input-group">
                        		<input type="search" class="form-control" placeholder="Search for products" id="searchInput" name="q">
                        		<div class="input-group-append">
                            		<button class="input-group-text bg-transparent text-primary" name="search">
                                		<i class="fa fa-search"></i>
                            		</button>
                        		</div>
                    		</div>
                		</form>
					</div>
                <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        <span class="h1 text-uppercase text-dark bg-light px-2">Thrift</span>
                        <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1">Store</span>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link">Beranda</a>
                            <a href="shop.php" class="nav-item nav-link">Toko</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle active" data-toggle="dropdown">Halaman <i class="fa fa-angle-down mt-1"></i></a>
                                <div class="dropdown-menu bg-primary rounded-0 border-0 m-0">
                                    <a href="cart.php" class="dropdown-item active">Keranjang Belanja</a>
                                    <a href="checkout.php" class="dropdown-item">Checkout</a>
                                    <a href="rincian-pesanan.php" class="dropdown-item">Rincian Pesanan</a>
                                </div>
                            </div>
                            <!-- <a href="contact.php" class="nav-item nav-link">Kontak</a> -->
                        </div>
                        <div class="navbar-nav ml-auto py-0 d-none d-lg-block">
                            <a href="cart.php" class="btn px-0 ml-3">
                                <i class="fas fa-shopping-cart text-primary"></i>
                                <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;"><?= $row2['count(*)'] ?></span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="index.php">Beranda</a>
                    <a class="breadcrumb-item text-dark" href="shop.php">Toko</a>
                    <span class="breadcrumb-item active">Keranjang Belanja</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Cart Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-light table-borderless table-hover text-center mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        <?php $no = 0 ?>
                        <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td class="align-middle"><img src="img/<?= $row['gambar'] ?>" alt="<?= $row['gambar'] ?>" style="width: 50px;"></td>
                            <td class="align-middle"><?= $row['nama'] ?></td>
                            <!-- <?php $row['total'] = $row['harga'] * $row['jumlah'] ?> -->
                            <?php $row['harga'] = number_format((float)$row['harga'], 0, ',', '.') ?>
                            <td class="align-middle">Rp <?= $row['harga'] ?></td>
                            <td class="align-middle">
                                <?= $row['jumlah'] ?>
                            </td>
                            <?php $total += $row['total'] ?>
                            <?php $row['total'] = number_format((float)$row['total'], 0, ',', '.') ?>
                            <td class="align-middle">Rp <?= $row['total'] ?></td>
                            <td class="align-middle">
                                <form method="post">
                                    <input type="hidden" value="<?= $row['id_chekout'] ?>" name="id_chekout">
                                    <input type="hidden" value="<?= $row['jumlah'] ?>" name="jumlah">
                                    <input type="hidden" value="<?= $row['barang_id'] ?>" name="barang_id">
                                    <button class="btn btn-sm btn-danger" name="remove" onclick="return confirm('Yakin ingin menghapus?')"><i class="fa fa-times"></i></button>
                                </form>
                            </td>
                            <?php $ada = true ?>
                        </tr>
                        <?php } ?>
                        <?php if ($ada == false) { ?>
                        <tr>
                            <td colspan="6">Tidak ada barang</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-4">
                <form class="mb-30" action="">
                    <div class="input-group">
                        <input type="text" class="form-control border-0 p-4" placeholder="Coupon Code">
                        <div class="input-group-append">
                            <button class="btn btn-primary">Apply Coupon</button>
                        </div>
                    </div>
                </form>
                <?php if ($ada == true) { ?>
                <form method="post">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Ringkasan Keranjang</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <?php $row = $cek->fetchArray(); ?>
                            <h6>Subtotal</h6>
                            <?php $row['total_harga'] = $row['total'] + $total ?>
                            <input type="hidden" name="total_harga" value="<?= $row['total_harga'] ?>">
                            <input type="hidden" name="total" value="<?= $total ?>">
                            <?php $row['total_harga'] = number_format((float)$row['total_harga'], 0, ',', '.') ?>
                            <h6>Rp <?= $row['total_harga'] ?></h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Diskon</h6>
                            <h6 class="font-weight-medium">Rp 0</h6>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5 name="total_harga">Rp <?= $row['total_harga'] ?></h5>
                        </div>
                        <button class="btn btn-block btn-primary font-weight-bold my-3 py-3" name="checkout" onclick="return confirm('Lanjutkan ke pembayaran?')">Lanjutkan Pembayaran</button>
                    </div>
                </div>
                </form>
                <?php } ?>
                <?php if ($ada == false) { ?>
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Ringkasan Keranjang</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h6>Subtotal</h6>
                            <h6>Rp 0</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Diskon</h6>
                            <h6 class="font-weight-medium">Rp 0</h6>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5>Rp 0</h5>
                        </div>
                        <button class="btn btn-block btn-primary font-weight-bold my-3 py-3" disabled>Lanjutkan Pembayaran</button>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Cart End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    &copy; <a class="text-primary" href="thriftstore.wuaze.com">Thrift Store</a>. All Rights Reserved. Designed
                    by
                    <a class="text-primary" href="https://htmlcodex.com">Egi Seto</a>
                    <br>Distributed By: <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                </p>
            </div>
            <div class="col-md-6 px-xl-0 text-center text-md-right">
                <img class="img-fluid" src="img/payments.png" alt="">
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
	function deteksiMobile() {
		const userAgent = navigator.userAgent;
		// Regex untuk mendeteksi HP/Android/iPhone
		if (/Android|Mobi|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(userAgent)) {
			return true;
		}
		return false;
	}

	if (deteksiMobile()) {
		// Tampilkan jika HP
		document.getElementById("konten-hp").style.display = "block";
	} else {
		// Sembunyikan/tetap sembunyikan jika bukan HP
		document.getElementById("konten-hp").style.display = "none";
	}
	</script>
</body>

</html>