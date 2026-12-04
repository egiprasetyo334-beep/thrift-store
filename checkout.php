<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username'])) {
    header("location:shop.php");
}

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $id_user = $_SESSION['id_user'];
    $cek = $data->query("SELECT user.*, chekout.*, barang.* FROM chekout
        JOIN barang ON chekout.barang_id = barang.id_barang
        JOIN user ON chekout.user_chekout_id = user.id_user
        WHERE user_chekout_id = '$id_user' AND status = 'Siap Dipesan'
    ");
    $row = $cek->fetchArray();

    $cek3 = $data->query("SELECT barang.* FROM chekout
        JOIN barang ON chekout.barang_id = barang.id_barang
        WHERE user_chekout_id = '$id_user' AND status = 'Siap Dipesan'
    ");

    if ($row == false) {
        header("location:cart.php");
    }

    $cek2 = $data->query("SELECT count(*) FROM chekout
        WHERE user_chekout_id = '$id_user' AND status = 'Belum Dipesan' OR status = 'Siap Dipesan'
    ");
    $row2 = $cek2->fetchArray();
}

if (isset($_POST['logout'])) {
    session_destroy();
    echo "<script>alert('Anda telah logout!'); location.href='login.php';</script>";
}

if (isset($_POST['pesan'])) {
    $payment = $_POST['payment'];
    $data->exec("PRAGMA foreign_keys = OFF");
    $data->exec("UPDATE chekout SET status = 'Sudah Pesan' WHERE status = 'Belum Dipesan' OR status = 'Siap Dipesan'");

    echo "<script>alert('Pesanan sedang menunggu disetujui penjual!'); location.href='index.php';</script>";
}

$cek6 = $data->query("SELECT * FROM user WHERE id_user = 8");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Thrift - Store | Marketplace Barang Bekas</title>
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
                            <!- <hr> ->
                            <!- <a class="dropdown-item" href="logout.php" onclick="return confirm('Yakin ingin keluar?')" style="color: red">Logout</a> ->
                            <form method="post">
                                <button class="dropdown-item" name="logout" onclick="return confirm('Yakin Ingin Keluar?')" style="color: red">-> Logout</button>
                            </form>
                        </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="d-inline-flex align-items-center d-block d-lg-none">
                    <?php if (isset($_SESSION['id_user'])) { ?>
                        <a href="cart.php" class="btn px-0 ml-2">
                            <i class="fas fa-shopping-cart text-dark"></i>
                            <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;"><?= $row2['count(*)'] ?></span>
                        </a>
                    <?php } ?>
                    <?php if (!isset($_SESSION['id_user'])) { ?>
                        <a href="login.php" class="btn px-0 ml-2">
                            <i class="fas fa-shopping-cart text-dark"></i>
                            <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;">0</span>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                <a href="" class="text-decoration-none">
                    <span class="h1 text-uppercase text-primary bg-dark px-2">Thrift</span>
                    <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">Store</span>
                </a>
            </div>
            <div class="col-lg-4 col-6 text-left">
                <form action="shop.php">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for products" name="q">
                        <div name="search" class="input-group-append">
                            <span class="input-group-text bg-transparent text-primary">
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
                                <a href="?kategori=pria" class="dropdown-item">Pakaian Pria</a>
                                <a href="?kategori=wanita" class="dropdown-item">Pakaian Wanita</a>
                                <a href="?kategori=anak" class="dropdown-item">Pakaian Anak Anak</a>
                            </div>
                        </div>
                        <a href="?kategori=perabotan" class="nav-item nav-link">Perabotan</a>
                        <a href="?kategori=elektronik" class="nav-item nav-link">Elektronik</a>
                        <a href="?kategori=tas" class="nav-item nav-link">Tas</a>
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
                                    <a href="cart.php" class="dropdown-item">Keranjang Belanja</a>
                                    <a href="checkout.php" class="dropdown-item active">Checkout</a>
                                    <a href="rincian-pesanan.php" class="dropdown-item">Rincian Pesanan</a>
                                </div>
                            </div>
                            <a href="contact.php" class="nav-item nav-link">Kontak</a>
                        </div>
                        <div class="navbar-nav ml-auto py-0 d-none d-lg-block">
                            <?php if (isset($_SESSION['id_user'])) { ?>
                                <a href="cart.php" class="btn px-0 ml-3">
                                    <i class="fas fa-shopping-cart text-primary"></i>
                                    <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;"><?= $row2['count(*)'] ?></span>
                                </a>
                            <?php } ?>
                            <?php if (!isset($_SESSION['id_user'])) { ?>
                                <a href="login.php" class="btn px-0 ml-3">
                                    <i class="fas fa-shopping-cart text-primary"></i>
                                    <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;">0</span>
                                </a>
                            <?php } ?>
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
                    <a class="breadcrumb-item text-dark" href="cart.php">Keranjang Belanja</a>
                    <span class="breadcrumb-item active">Checkout</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Alamat Penagihan</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Nama Penerima</label>
                            <input class="form-control" type="text" value="<?= $row['nama_pengguna'] ?>" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>E-mail</label>
                            <input class="form-control" type="text" value="<?= $row['username'] ?>" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Nomor Telepon</label>
                            <input class="form-control" type="number" placeholder="No HP" value="<?= $row['no'] ?>" disabled>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>No.Jalan / Blok</label>
                            <input class="form-control" type="text" placeholder="123 Street">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kabupaten / Kota</label>
                            <input class="form-control" type="text" placeholder="New York">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Kode Pos</label>
                            <input class="form-control" type="text" placeholder="123">
                        </div>
                    </div>
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" name="save">
                        <label class="custom-control-label" for="newaccount">Simpan Alamat</label>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Jumlah Pesanan</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom">
                        <h6 class="mb-3">Nama Produk</h6>
                        <?php $total_harga = $row['total_harga'] ?>
                        <?php while ($row2 = $cek3->fetchArray()) { ?>
                        <div class="d-flex justify-content-between">
                            <p><?= $row2['nama'] ?></p>
                        </div>
                        <?php } ?>
                    </div>
                    <div class="border-bottom pt-3 pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h6>Subtotal</h6>
                            <?php $total_harga = number_format($total_harga, 0, ',', '.') ?>
                            <h6>Rp <?= $total_harga ?></h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Diskon</h6>
                            <h6 class="font-weight-medium">Rp 0</h6>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5>Rp <?= $total_harga ?></h5>
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Pembayaran</span></h5>
                    <div class="bg-light p-30">
                        <form method="post">
                            <!-- <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment" id="paypal" disabled>
                                    <label class="custom-control-label" for="paypal">Paypal [Belum didukung]</label>
                                </div>
                            </div> -->
                            <div class="form-group">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment" value="cod" id="directcheck" checked>
                                    <label class="custom-control-label" for="directcheck">COD (Bayar Ditempat)</label>
                                </div>
                            </div>
                            <!-- <div class="form-group mb-4">
                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" name="payment" id="banktransfer" disabled>
                                    <label class="custom-control-label" for="banktransfer">Transfer Bank [Belum didukung]</label>
                                </div>
                            </div> -->
                            <button class="btn btn-block btn-primary font-weight-bold py-3" name="pesan">Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Checkout End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row px-xl-5 pt-5">
            <div class="col-lg-4 col-md-12 mb-5 pr-3 pr-xl-5">
                <h5 class="text-secondary text-uppercase mb-4">Get In Touch</h5>
                <p class="mb-4">No dolore ipsum accusam no lorem. Invidunt sed clita kasd clita et et dolor sed dolor. Rebum tempor no vero est magna amet no</p>
                <p class="mb-2"><i class="fa fa-map-marker-alt text-primary mr-3"></i>123 Street, New York, USA</p>
                <p class="mb-2"><i class="fa fa-envelope text-primary mr-3"></i>info@example.com</p>
                <p class="mb-0"><i class="fa fa-phone-alt text-primary mr-3"></i>+012 345 67890</p>
            </div>
            <div class="col-lg-8 col-md-12">
                <div class="row">
                    <div class="col-md-4 mb-5">
                        <h5 class="text-secondary text-uppercase mb-4">Quick Shop</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Home</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Our Shop</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shop Detail</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shopping Cart</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Checkout</a>
                            <a class="text-secondary" href="#"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-5">
                        <h5 class="text-secondary text-uppercase mb-4">My Account</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Home</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Our Shop</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shop Detail</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Shopping Cart</a>
                            <a class="text-secondary mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Checkout</a>
                            <a class="text-secondary" href="#"><i class="fa fa-angle-right mr-2"></i>Contact Us</a>
                        </div>
                    </div>
                    <div class="col-md-4 mb-5">
                        <h5 class="text-secondary text-uppercase mb-4">Newsletter</h5>
                        <p>Duo stet tempor ipsum sit amet magna ipsum tempor est</p>
                        <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Your Email Address">
                                <div class="input-group-append">
                                    <button class="btn btn-primary">Sign Up</button>
                                </div>
                            </div>
                        </form>
                        <h6 class="text-secondary text-uppercase mt-4 mb-3">Follow Us</h6>
                        <div class="d-flex">
                            <a class="btn btn-primary btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-primary btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    &copy; <a class="text-primary" href="#">Domain</a>. All Rights Reserved. Designed
                    by
                    <a class="text-primary" href="https://htmlcodex.com">HTML Codex</a>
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