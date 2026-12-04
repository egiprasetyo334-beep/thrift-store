<?php
include 'koneksi.php';
session_start();

$cek = $data->query("SELECT * FROM barang ORDER BY id_barang DESC");
$cek2 = $data->query("SELECT * FROM barang ORDER BY RANDOM() LIMIT 2");
$cek3 = $data->query("SELECT * FROM barang ORDER BY id_barang DESC LIMIT 3");
$cek5 = $data->query("SELECT kategori, gambar, count(*), SUM(stok) FROM barang GROUP BY kategori");
$cek6 = $data->query("SELECT * FROM user WHERE id_user = 8");

$row = $cek->fetchArray();
$row2 = $cek3->fetchArray();

if (isset($_SESSION['id_user'])) {
    $username = $_SESSION['username'];
    $id_user = $_SESSION['id_user'];

    $cek4 = $data->query("SELECT count(*) FROM chekout
        WHERE user_chekout_id = '$id_user' AND status = 'Belum Dipesan' OR status = 'Siap Dipesan'
    ");
    $row4 = $cek4->fetchArray(SQLITE3_ASSOC);
    
    // $cek4 = $data->query("SELECT * FROM chekout
    //     WHERE user_id = '$id_user'
    // ");
    // $row4 = $cek4->fetchArray(SQLITE3_ASSOC);
    // $cart = count($row4['barang']);

}

// if (isset($_POST['logout'])) {
//     session_destroy();
// }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Thrift-Store | Marketplace Barang Bekas</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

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
                    <a class="text-body" href="">FAQs</a>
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
                        <?php if (!isset($username)) { ?>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="login2-1.php">Login</a>
                            <a class="dropdown-item" href="register.php">Daftar</a>
                        </div>
                        <?php } ?>
                        <?php if (isset($username)) { ?>
                        <div class="dropdown-menu dropdown-menu-right">
                            <span class="dropdown-item">Selamat datang <b><?= $_SESSION['nama_pengguna'] ?></b></span>
                            <?php if ($_SESSION['role'] == 'User') { ?>
                            <a class="dropdown-item" href="jual.php">-> Mulai Jualan</a>
                            <?php } else if ($_SESSION['role'] == 'Penjual') { ?>
                            <a class="dropdown-item" href="admin.php">-> Toko Saya</a>
                            <?php } else if ($_SESSION['role'] == 'Admin') { ?>
                            <a class="dropdown-item" href="admin.php">-> Halaman Admin</a>
                            <?php } ?>
                            <!-- <hr> -->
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
                        <a href="fav.php" class="btn px-0 ml-2">
                        <a href="cart.php" class="btn px-0 ml-2">
                            <i class="fas fa-shopping-cart text-dark"></i>
                            <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;"><?= $row4['count(*)'] ?></span>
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
            <div class="col-lg-4 col-6 text-right">
                <?php while ($row = $cek6->fetchArray()) { ?>
                    <?php $format = substr($row['no'], 0, 3) . '-' . substr($row['no'], 3, 4) . '-' . substr($row['no'], 7); ?>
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
                    <a href="index.php" class="text-decoration-none d-block d-lg-none">
                        <span class="h1 text-uppercase text-dark bg-light px-2">Thrift</span>
                        <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1">Store</span>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.php" class="nav-item nav-link active">Beranda</a>
                            <a href="shop.php" class="nav-item nav-link">Toko</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Halaman <i class="fa fa-angle-down mt-1"></i></a>
                                <div class="dropdown-menu bg-primary rounded-0 border-0 m-0">
                                    <a href="cart.php" class="dropdown-item">Keranjang Belanja</a>
                                    <a href="checkout.php" class="dropdown-item">Check-out</a>
                                    <a href="rincian-pesanan.php" class="dropdown-item">Rincian Pesanan</a>
                                </div>
                            </div>
                            <!-- <a href="contact.php" class="nav-item nav-link">Kontak</a> -->
                        </div>
                        <div class="navbar-nav ml-auto py-0 d-none d-lg-block">
                            <?php if (isset($_SESSION['id_user'])) { ?>
                                <!-- <a href="fav.php" class="btn px-0">
                                    <i class="fas fa-heart text-primary"></i>
                                    <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;">0</span>
                                </a> -->
                                <a href="cart.php" class="btn px-0 ml-3">
                                    <i class="fas fa-shopping-cart text-primary"></i>
                                    <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;"><?= $row4['count(*)'] ?></span>
                                </a>
                            <?php } ?>
                            <?php if (!isset($_SESSION['id_user'])) { ?>
                                <a href="login.php" class="btn px-0">
                                    <!-- <i class="fas fa-heart text-primary"></i>
                                    <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;">0</span>
                                </a> -->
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


    <!-- Carousel Start -->
    <div class="container-fluid mb-3">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <div id="header-carousel" class="carousel slide carousel-fade mb-30 mb-lg-0" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#header-carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#header-carousel" data-slide-to="1"></li>
                        <li data-target="#header-carousel" data-slide-to="2"></li>
                    </ol>
                    <div class="carousel-inner">
                        <div class="carousel-item position-relative active" style="height: 430px;">
                            <img class="position-absolute w-100 h-100" src="img/<?= $row2['gambar'] ?>" style="object-fit: cover;">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown"><?= $row2['nama'] ?></h1>
                                    <p class="mx-md-5 px-5 animate__animated animate__bounceIn"><?= $row2['deskripsi'] ?></p>
                                    <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="detail.php?id=<?= $row2['id_barang'] ?>">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <?php while ($row2 = $cek3->fetchArray()) { ?>
                        <div class="carousel-item position-relative" style="height: 430px;">
                            <img class="position-absolute w-100 h-100" src="img/<?= $row2['gambar'] ?>" style="object-fit: cover;">
                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                <div class="p-3" style="max-width: 700px;">
                                    <h1 class="display-4 text-white mb-3 animate__animated animate__fadeInDown"><?= $row2['nama'] ?></h1>
                                    <p class="mx-md-5 px-5 animate__animated animate__bounceIn"><?= $row2['deskripsi'] ?></p>
                                    <a class="btn btn-outline-light py-2 px-4 mt-3 animate__animated animate__fadeInUp" href="detail.php?id=<?= $row2['id_barang'] ?>">Shop Now</a>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <?php if ($row = $cek->fetchArray()) { ?>
                <div class="product-offer mb-30" style="height: 200px;">
                    <img class="img-fluid" src="img/baju.jpg" alt="">
                    <div class="offer-text">
                        <h6 class="text-white text-uppercase">Save 20%</h6>
                        <h3 class="text-white mb-3">Special Offer</h3>
                        <a href="" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
                <?php } ?>
                <div class="product-offer mb-30" style="height: 200px;">
                    <img class="img-fluid" src="img/samsung-s23.jpg" alt="">
                    <div class="offer-text">
                        <h6 class="text-white text-uppercase">Save 20%</h6>
                        <h3 class="text-white mb-3">Special Offer</h3>
                        <a href="" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Featured Start -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Produk Berkualitas</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Pengiriman Gratis</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Pengembalian 14 hari</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center bg-light mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Tersedia 24/7</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Featured End -->


    <!-- Categories Start -->
    <div class="container-fluid pt-5">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Kategori</span></h2>
        <div class="row px-xl-5 pb-3">
            <?php while ($row = $cek5->fetchArray()) { ?>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <a class="text-decoration-none" href="shop.php?kategori2=<?= $row['kategori'] ?>">
                    <div class="cat-item d-flex align-items-center mb-4">
                        <div class="overflow-hidden" style="width: 100px; height: 100px;">
                            <img class="img-fluid" src="img/<?= $row['gambar'] ?>" alt="">
                        </div>
                        <div class="flex-fill pl-3">
                            <h6>Kategori <?= $row['kategori'] ?></h6>
                            <small class="text-body"><?= $row['SUM(stok)'] ?> Produk</small>
                        </div>
                    </div>
                </a>
            </div>
            <?php } ?>
        </div>
    </div>
    <!-- Categories End -->


    <!-- Products Start -->
    <div class="container-fluid pt-5 pb-3">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Mungkin Anda Juga Suka</span></h2>
        <div class="row px-xl-5">
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <?php while ($row = $cek2->fetchArray()) { ?>
                <div class="product-item bg-light mb-4">
                    <div class="product-img position-relative overflow-hidden">
                        <a href="detail.php?id=<?= $row['id_barang'] ?>">
                            <img class="img-fluid w-100" src="img/<?= $row['gambar'] ?>" alt="">
                        </a>
                    </div>
                    <div class="text-center py-4">
                        <a class="h6 text-decoration-none text-truncate" href="detail.php?id=<?= $row['id_barang'] ?>"><?= $row['nama'] ?></a>
                        <div class="d-flex align-items-center justify-content-center mt-2">
                            <?php $row['harga'] = number_format((float)$row['harga'], 0, ',', '.') ?>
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
                <?php } ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <?php while ($row = $cek2->fetchArray()) { ?>
                <div class="product-item bg-light mb-4">
                    <div class="product-img position-relative overflow-hidden">
                        <a href="detail.php?id=<?= $row['id_barang'] ?>">
                            <img class="img-fluid w-100" src="img/<?= $row['gambar'] ?>" alt="">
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
                <?php } ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <?php while ($row = $cek2->fetchArray()) { ?>
                <div class="product-item bg-light mb-4">
                    <div class="product-img position-relative overflow-hidden">
                        <a href="detail.php?id=<?= $row['id_barang'] ?>">
                            <img class="img-fluid w-100" src="img/<?= $row['gambar'] ?>" alt="">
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
                <?php } ?>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <?php while ($row = $cek2->fetchArray()) { ?>
                <div class="product-item bg-light mb-4">
                    <div class="product-img position-relative overflow-hidden">
                        <a href="detail.php?id=<?= $row['id_barang'] ?>">
                            <img class="img-fluid w-100" src="img/<?= $row['gambar'] ?>" alt="">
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
                <?php } ?>
            </div>
        </div>
    </div>
    <!-- Products End -->

    <!-- Vendor Start -->
    <!-- <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel vendor-carousel">
                    <div class="bg-light p-4">
                        <img src="img/vendor-1.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-2.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-3.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-4.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-5.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-6.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-7.jpg" alt="">
                    </div>
                    <div class="bg-light p-4">
                        <img src="img/vendor-8.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- Vendor End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    &copy; <a class="text-primary" href="https://thriftstore.wuaze.com">Thrift Store</a>. All Rights Reserved. Designed
                    by
                    <a class="text-primary" href="https://htmlcodex.com">Egi Seto</a>
                    <!-- <br>Distributed By: <a href="https://themewagon.com" target="_blank">ThemeWagon</a> -->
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