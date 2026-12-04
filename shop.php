<?php
include 'koneksi.php';
session_start();

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $id_user = $_SESSION['id_user'];
    $cek2 = $data->query("SELECT * FROM chekout WHERE user_chekout_id = '$id_user'");
    $row2 = $cek2->fetchArray(SQLITE3_ASSOC);

    $cek3 = $data->query("SELECT count(*) FROM chekout
        WHERE user_chekout_id = '$id_user'
        AND status = 'Belum Dipesan' OR status = 'Siap Dipesan'
    ");
    $row = $cek3->fetchArray(SQLITE3_ASSOC);
}

$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    ORDER BY id_barang DESC
    LIMIT 7
");
$row3 = $cek->fetchArray(SQLITE3_ASSOC);
$cek6 = $data->query("SELECT * FROM user WHERE id_user = 8");

if (isset($_GET['search'])) {
    $search = $_GET['q'];
    $cek = $data->query("SELECT user.*, barang.* FROM barang
        JOIN user ON barang.user_id = user.id_user
        WHERE nama LIKE '%$search%' OR kategori LIKE '%$search%'
        ORDER BY id_barang DESC
    ");
}

$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

if (isset($_GET['kategori'])) {
    $kategori2 = implode(', ', $kategori);
    if ($kategori2 > 1) {
        $cek = $data->query("SELECT user.*, barang.* FROM barang
            JOIN user ON barang.user_id = user.id_user
            WHERE kategori IN ('$kategori2')
        ");
    }
    $cek = $data->query("SELECT user.*, barang.* FROM barang
        JOIN user ON barang.user_id = user.id_user
        WHERE kategori = '$kategori2'
        ORDER BY id_barang DESC
    ");
}

if (isset($_GET['kategori2'])) {
    $kategori3 = $_GET['kategori2'];
    $cek = $data->query("SELECT user.*, barang.* FROM barang
        JOIN user ON barang.user_id = user.id_user
        WHERE kategori = '$kategori3'
        ORDER BY id_barang DESC
    ");
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location:index.php");
}

$ada = false;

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
            <?php } if ($_SESSION['role'] == 'User') { ?>
            <a class="text-body" href="jual.php">Mulai Jualan</a>
            <?php } if ($_SESSION['role'] == 'Admin') { ?>
            <a class="text-body" href="admin.php">Halaman Admin</a>
            <?php } ?>
            <?php } if (!isset($_SESSION['id_user'])) { ?>
            <a class="text-body" href="login.php" onclick="return confirm('Anda harus login terlebih dahulu')">Mulai Jualan</a>
            <?php } ?>
        </div>
    </div>
    <div class="col-lg-6 text-center text-lg-right">
        <div class="d-inline-flex align-items-center">
            <div class="btn-group">
                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">My Account</button>
                <?php if (!isset($_SESSION['id_user'])) { ?>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="login.php">Login</a>
                    <a class="dropdown-item" href="register.php">Daftar</a>
                </div>
                <?php } ?>
                <?php if (isset($_SESSION['id_user'])) { ?>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item">Selamat datang <b><?= $_SESSION['nama_pengguna'] ?></b></span>
                    <?php if ($_SESSION['role'] == 'User') { ?>
                    <a class="dropdown-item" href="jual.php">-> Mulai Jualan</a>
                    <?php } else if ($_SESSION['role'] == 'Penjual') { ?>
                    <a class="dropdown-item" href="admin.php">-> Toko Saya</a>
                    <?php } else if ($_SESSION['role'] == 'Admin') { ?>
                    <a class="dropdown-item" href="admin.php">-> Halaman Admin</a>
                    <?php } ?>
                    <a class="dropdown-item" href="logout.php" onclick="return confirm('Yakin ingin keluar?')" style="color: red">-> Logout</a>
                    <!-- <form method="post">
                        <button class="dropdown-item" name="logout" onclick="return confirm('Yakin Ingin Keluar?')" style="color: red">-> Logout</button>
                    </form> -->
                </div>
                <?php } ?>
            </div>
        </div>

        <div class="d-inline-flex align-items-center d-block d-lg-none">
            <?php if (isset($_SESSION['id_user'])) { ?>
            <a href="cart.php" class="btn px-0 ml-2">
                <i class="fas fa-shopping-cart text-dark"></i>
                <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;"><?= $row['count(*)'] ?></span>
            </a>
            <?php } ?>
            <?php if (!isset($_SESSION['id_user'])) { ?>
            <a href="cart.php" class="btn px-0 ml-2">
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
                <?php if (!isset($_GET['search'])) { ?>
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
                <?php } ?>
                <?php if (isset($_GET['search'])) { ?>
                <form action="shop.php" method="get">
                    <div class="input-group">
                        <input type="search" class="form-control" placeholder="Search for products" id="searchInput" name="q" value="<?= $search ?>">
                        <div class="input-group-append">
                            <button class="input-group-text bg-transparent text-primary" name="search">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
                <?php } ?>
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
                                <a href="?kategori2=Pria" class="dropdown-item">Pakaian Pria</a>
                                <a href="?kategori2=Wanita" class="dropdown-item">Pakaian Wanita</a>
                                <a href="?kategori2=Anak" class="dropdown-item">Pakaian Anak Anak</a>
                            </div>
                        </div>
                        <a href="?kategori2=Perabotan" class="nav-item nav-link">Perabotan</a>
                        <a href="?kategori2=Elektronik" class="nav-item nav-link">Elektronik</a>
                        <a href="?kategori2=Tas" class="nav-item nav-link">Tas</a>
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
                    <a href="index.php" class="text-decoration-none d-block d-lg-none">
                        <span class="h1 text-uppercase text-dark bg-light px-2">Thrift</span>
                        <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1">Shop</span>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link">Beranda</a>
                            <a href="shop.php" class="nav-item nav-link active">Toko</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Halaman <i class="fa fa-angle-down mt-1"></i></a>
                                <div class="dropdown-menu bg-primary rounded-0 border-0 m-0">
                                    <a href="cart.php" class="dropdown-item">Keranjang Belanja</a>
                                    <a href="checkout.php" class="dropdown-item">Checkout</a>
                                    <a href="rincian-pesanan.php" class="dropdown-item">Rincian Pesanan</a>
                                </div>
                            </div>
                            <!-- <a href="contact.php" class="nav-item nav-link">Kontak</a> -->
                        </div>
                        <div class="navbar-nav ml-auto py-0 d-none d-lg-block">
                            <?php if (isset($_SESSION['id_user'])) { ?>
                            <a href="cart.php" class="btn px-0 ml-3">
                                <i class="fas fa-shopping-cart text-primary"></i>
                                <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;"><?= $row['count(*)'] ?></span>
                            </a>
                            <?php } ?>
                            <?php if (!isset($_SESSION['id_user'])) { ?>
                            <a href="cart.php" class="btn px-0 ml-3">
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
                    <span class="breadcrumb-item active">Toko</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <!-- Shop Sidebar Start -->
            <div class="col-lg-3 col-md-4">
                <!-- Price Start -->
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter Menurut Jenis</span></h5>
                <div class="bg-light p-4 mb-30">
                    <form method="get">
                        <?php $row3 = isset($_GET['kategori']) ? $_GET['kategori'] : []; ?>
                        <!-- <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" id="price-all" onchange="this.form.submit()" <?= empty($row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-all">Semua Jenis</label>
                        </div> -->
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="radio" class="custom-control-input" id="price-1" name="kategori[]" value="Pria" onchange="this.form.submit()" <?= in_array('Pria', $row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-1">Pakaian Pria</label>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="radio" class="custom-control-input" id="price-2" name="kategori[]" value="Wanita" onchange="this.form.submit()" <?= in_array('Wanita', $row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-2">Pakaian Wanita</label>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="radio" class="custom-control-input" id="price-3" name="kategori[]" value="Anak" onchange="this.form.submit()" <?= in_array('Anak', $row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-3">Pakaian Anak</label>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="radio" class="custom-control-input" id="price-4" name="kategori[]" value="Perabotan" onchange="this.form.submit()" <?= in_array('Perabotan', $row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-4">Perabotan</label>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                            <input type="radio" class="custom-control-input" id="price-5" name="kategori[]" value="Elektronik" onchange="this.form.submit()" <?= in_array('Elektronik', $row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-5">Elektronik</label>
                        </div><br>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                            <input type="radio" class="custom-control-input" id="price-6" name="kategori[]" value="Tas" onchange="this.form.submit()" <?= in_array('Tas', $row3) ? 'checked' : ''; ?> />
                            <label class="custom-control-label" for="price-6">Tas</label>
                        </div>
                        <a href="shop.php" class="btn btn-primary" style="margin-left: 75%">Reset</a>
                    </form>
                </div>
            </div>
            <!-- Shop Sidebar End -->


            <!-- Shop Product Start -->
            <div class="col-lg-9 col-md-8">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                        </div>
                    </div>
                    <?php while ($row = $cek->fetchArray()) { ?>
                    <?php $ada = true ?>
                    <div class="col-lg-4 col-md-6 col-sm-6 pb-1">
                        <div class="product-item bg-light mb-4" id="dataList">
                            <div class="product-img position-relative overflow-hidden">
                                <a href="detail.php?id=<?= $row['id_barang'] ?>">
                                    <img class="img-fluid w-100" src="img/<?= $row['gambar'] ?>" alt="<?= $row['gambar'] ?>">
                                </a>
                            </div>
                            <div class="text-center py-4">
                                <a class="h6 text-decoration-none text-truncate" href="detail.php?id=<?= $row['id_barang'] ?>"><?= $row['nama'] ?></a>
                                <div class="d-flex align-items-center justify-content-center mt-2">
                                    <?php $row['harga'] = number_format((float)$row['harga'], 0, ',', '.') ?>
                                    <?php $row['harga'] ?>
                                    <h5>Rp <?= $row['harga'] ?></h5>
                                </div>
                                <div class="d-flex align-items-center justify-content-center mb-1">
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small class="fa fa-star text-primary mr-1"></small>
                                    <small>(99)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <?php if ($ada == false) { ?>
                        <h5 style="margin: auto">Tidak ada barang</h5>
                    <?php } ?>
                    <div class="col-12">
                        <nav>
                          <ul class="pagination justify-content-center">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</span></a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                          </ul>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- Shop Product End -->
        </div>
    </div>
    <!-- Shop End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    &copy; <a class="text-primary" href="https://thriftstore.wuaze.com">Thrift Store</a>. All Rights Reserved. Designed
                    by
                    <a class="text-primary" href="">Egi Seto</a>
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