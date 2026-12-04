<?php
include 'koneksi.php';
session_start();

if (!isset($_GET['id'])) {
    header("location: shop.php");
}

$id = $_GET['id'];
$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE id_barang = '$id'
    ORDER BY id_barang DESC
");
$row = $cek->fetchArray(SQLITE3_ASSOC);

$cek6 = $data->query("SELECT * FROM user WHERE id_user = 8");


if (isset($_SESSION['id_user'])) {
    $username = $_SESSION['username'];
    $id_user = $_SESSION['id_user'];
    $cek3 = $data->query("SELECT * FROM chekout WHERE user_chekout_id = '$id_user'");
    $row3 = $cek3->fetchArray();

    $cek5 = $data->query("SELECT count(*) FROM chekout
        WHERE user_chekout_id = '$id_user' AND status = 'Belum Dipesan'
    ");
    $row5 = $cek5->fetchArray();
}

$cek2 = $data->query("SELECT * FROM barang");

if (isset($_POST['add'])) {
    $data->exec("PRAGMA foreign_keys = OFF");
    if ($_POST['jumlah'] <= 0) {
        echo "<script>alert('Jumlah Tidak Boleh Kosong!')</script>";
    }
    if (!isset($_SESSION['id_user'])) {
        echo "<script>alert('Silahkan login dulu'); location.href='login2.php?id=$id';</script>";
    } else if ($row['stok'] < $_POST['jumlah']) {
        echo "<script>alert('Stok tidak mencukupi'); location.href='detail.php?id=$id';</script>";
    } else {
        
        $jumlah = $_POST['jumlah'];
        $id = $_GET['id'];
        $id_user = $_SESSION['id_user'];
        $total = $row['harga'] * $jumlah;

        $cek4 = $data->query("SELECT * FROM chekout
            WHERE user_chekout_id = '$id_user' AND barang_id = '$id' AND status = 'Belum Dipesan'
        ");
        $row4 = $cek4->fetchArray(SQLITE3_ASSOC);

        if ($row4 !== false) {
            $data->exec("UPDATE chekout SET jumlah = jumlah + '$jumlah' WHERE barang_id = '$id' AND user_chekout_id = '$id_user'");
            $data->exec("UPDATE barang SET stok = stok - '$jumlah' WHERE id_barang = '$id'");
        } else {
            $data->exec("INSERT INTO chekout (user_chekout_id, barang_id, jumlah, status) VALUES
                ('$id_user', '$id', '$jumlah', 'Belum Dipesan')
            ");
            $data->exec("UPDATE barang SET stok = stok - '$jumlah' WHERE id_barang = '$id'");
        }
        
        echo "<script>alert('Berhasil menambahkan ke keranjang'); location.href='cart.php'</script>";
    }
} else {
    $data->exec("PRAGMA foreign_keys = ON");
}

if (isset($_POST['logout'])) {
    session_destroy();
    echo "<script>alert('Anda telah logout'); location.href='index.php';</script>";
}

// $cart = 1;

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
                    <a class="text-body" href="contact.php">Contact</a>
                    <span class="text-muted px-2">|</span>
                    <a class="text-body" href="">Help</a>
                    <span class="text-muted px-2">|</span>
                    <?php if (isset($_SESSION['role'])) { ?>
                    <?php if ($_SESSION['role'] == 'Penjual') { ?>
                    <a class="text-body" href="admin.php">Toko Saya</a>
                    <?php } else if ($_SESSION['role'] == 'User') { ?>
                    <a class="text-body" href="jual.php">Mulai Jualan</a>
                    <?php } ?>
                    <?php } else if (!isset($_SESSION['id_user'])) { ?>
                    <a class="text-body" href="login.php" onclick="return confirm('Anda harus login terlebih dahulu')">Mulai Jualan</a>
                    <?php } else { ?>
                    <a class="text-body" href="jual.php">Mulai Jualan</a>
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
                            <!-- <hr> -->
                            <a class="dropdown-item" href="logout.php" onclick="return confirm('Yakin ingin keluar?')" style="color: red">-> Logout</a>
                            <!-- <form method="post">
                                <button class="dropdown-item" name="logout" onclick="return confirm('Yakin Ingin Keluar?')" style="color: red">-> Logout</button>
                            </form> -->
                        </div>
                        <?php } ?>
                    </div>
                    <div class="d-inline-flex align-items-center d-block d-lg-none">
                        <?php if (isset($_SESSION['id_user'])) { ?>
                            <a href="cart.php" class="btn px-0 ml-2">
                                <i class="fas fa-shopping-cart text-dark"></i>
                                <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;"><?= $row5['count(*)'] ?></span>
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
        </div>
        <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
            <div class="col-lg-4">
                <a href="index.php" class="text-decoration-none">
                    <span class="h1 text-uppercase text-primary bg-dark px-2">Thrift</span>
                    <span class="h1 text-uppercase text-dark bg-primary px-2 ml-n1">Store</span>
                </a>
            </div>
            <div class="col-lg-4 col-6 text-left">
                <form action="">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search for products">
                        <div class="input-group-append">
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
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pakakian <i class="fa fa-angle-right float-right mt-1"></i></a>
                            <div class="dropdown-menu position-absolute rounded-0 border-0 m-0">
                                <a href="" class="dropdown-item">Pria</a>
                                <a href="" class="dropdown-item">Wanita</a>
                                <a href="" class="dropdown-item">Anak Anak</a>
                            </div>
                        </div>
                        <a href="" class="nav-item nav-link">Perabotan</a>
                        <a href="" class="nav-item nav-link">Elektronik</a>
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
                            <a href="detail.php?id=<?= $id ?>" class="nav-item nav-link active">Detail</a>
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
                                    <span class="badge text-secondary border border-secondary rounded-circle" style="padding-bottom: 2px;"><?= $row5['count(*)'] ?></span>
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
                    <a class="breadcrumb-item text-dark" href="shop.php">Toko</a>
                    <span class="breadcrumb-item active">Detail</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        <div class="row px-xl-5">
            <div class="col-lg-5 mb-30">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner bg-light">
                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="img/<?= $row['gambar'] ?>" alt="<?= $row['gambar'] ?>">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100 h-100" src="img/<?= $row['gambar2'] ?>" alt="<?= $row['gambar2'] ?>">
                        </div>
                        <!-- <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-3.jpg" alt="Image">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-4.jpg" alt="Image">
                        </div> -->
                    </div>
                    <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                    <h3><?= $row['nama'] ?></h3>
                    <div class="d-flex mb-3">
                        <?php if ($row['nilai'] == 5) { ?>
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                        </div>
                        <?php } else if ($row['nilai'] == 4) { ?>
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                        </div>
                        <?php } else if ($row['nilai'] == 4.5) { ?>
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                        </div>
                        <?php } else if ($row['nilai'] == 3) { ?>
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                            <small class="far fa-star"></small>
                        </div>
                        <?php } else if ($row['nilai'] == 2) { ?>
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                            <small class="far fa-star"></small>
                            <small class="far fa-star"></small>
                        </div>
                        <?php } else if ($row['nilai'] == 1) { ?>
                        <div class="text-primary mr-2">
                            <small class="fas fa-star"></small>
                            <small class="fas fa-star-half-alt"></small>
                            <small class="far fa-star"></small>
                            <small class="far fa-star"></small>
                            <small class="far fa-star"></small>
                        </div>
                        <?php } ?>
                        <small class="pt-1">(<?= $row['stok'] ?> Stock)</small>
                    </div>
                    <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                    <h3 class="font-weight-semi-bold mb-4">Rp <?= $row['harga'] ?></h3>
                    <p class="mb-4"><?= $row['deskripsi'] ?></p>
                    <br><br><br><br><br>
                    <form method="post" action="">
                    <div class="d-flex align-items-center mb-4 pt-2">
                        <div class="input-group quantity mr-3" style="width: 130px;">
                            <div class="input-group-btn">
                                <button type="button" class="btn btn-primary btn-minus" style="height: 38px">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>
                            <input name="jumlah" type="number" class="form-control bg-secondary border-0 text-center" value="1">
                            <div class="input-group-btn">
                                <button type="button" class="btn btn-primary btn-plus" style="height: 38px">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary px-3"  name="add"><i class="fa fa-shopping-cart mr-1"></i> Add To Cart</button>
                    </div>
                    </form>
                    <div class="d-flex pt-2">
                        <strong class="text-dark mr-2">Share on:</strong>
                        <div class="d-inline-flex">
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a class="text-dark px-2" href="">
                                <i class="fab fa-pinterest"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row px-xl-5">
            <div class="col">
                <div class="bg-light p-30">
                    <div class="nav nav-tabs mb-4">
                        <a class="nav-item nav-link text-dark active" data-toggle="tab" href="#tab-pane-1">Description</a>
                        <a class="nav-item nav-link text-dark" data-toggle="tab" href="#tab-pane-2">Information</a>
                        <a class="nav-item nav-link text-dark" data-toggle="tab" href="#tab-pane-3">Reviews (0)</a>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-pane-1">
                            <h4 class="mb-3">Deskripsi Produk</h4>
                            <p><?= $row['deskripsi_panjang'] ?>.</p>
                        </div>
                        <div class="tab-pane fade" id="tab-pane-2">
                            <h4 class="mb-3"><?= $row['nama_depan'] ?></h4>
                            <p>Eos no lorem eirmod diam diam, eos elitr et gubergren diam sea. Consetetur vero aliquyam invidunt duo dolores et duo sit. Vero diam ea vero et dolore rebum, dolor rebum eirmod consetetur invidunt sed sed et, lorem duo et eos elitr, sadipscing kasd ipsum rebum diam. Dolore diam stet rebum sed tempor kasd eirmod. Takimata kasd ipsum accusam sadipscing, eos dolores sit no ut diam consetetur duo justo est, sit sanctus diam tempor aliquyam eirmod nonumy rebum dolor accusam, ipsum kasd eos consetetur at sit rebum, diam kasd invidunt tempor lorem, ipsum lorem elitr sanctus eirmod takimata dolor ea invidunt.</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item px-0">
                                            Sit erat duo lorem duo ea consetetur, et eirmod takimata.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Amet kasd gubergren sit sanctus et lorem eos sadipscing at.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Duo amet accusam eirmod nonumy stet et et stet eirmod.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Takimata ea clita labore amet ipsum erat justo voluptua. Nonumy.
                                        </li>
                                      </ul> 
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item px-0">
                                            Sit erat duo lorem duo ea consetetur, et eirmod takimata.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Amet kasd gubergren sit sanctus et lorem eos sadipscing at.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Duo amet accusam eirmod nonumy stet et et stet eirmod.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Takimata ea clita labore amet ipsum erat justo voluptua. Nonumy.
                                        </li>
                                      </ul> 
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-pane-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-4">1 review for "Product Name"</h4>
                                    <div class="media mb-4">
                                        <img src="img/user.jpg" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;">
                                        <div class="media-body">
                                            <h6>John Doe<small> - <i>01 Jan 2045</i></small></h6>
                                            <div class="text-primary mb-2">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half-alt"></i>
                                                <i class="far fa-star"></i>
                                            </div>
                                            <p>Diam amet duo labore stet elitr ea clita ipsum, tempor labore accusam ipsum et no at. Kasd diam tempor rebum magna dolores sed sed eirmod ipsum.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h4 class="mb-4">Leave a review</h4>
                                    <small>Your email address will not be published. Required fields are marked *</small>
                                    <div class="d-flex my-3">
                                        <p class="mb-0 mr-2">Your Rating * :</p>
                                        <div class="text-primary">
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <form>
                                        <div class="form-group">
                                            <label for="message">Your Review *</label>
                                            <textarea id="message" cols="30" rows="5" class="form-control"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Your Name *</label>
                                            <input type="text" class="form-control" id="name">
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Your Email *</label>
                                            <input type="email" class="form-control" id="email">
                                        </div>
                                        <div class="form-group mb-0">
                                            <input type="submit" value="Leave Your Review" class="btn btn-primary px-3">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->


    <!-- Products Start -->
    <div class="container-fluid py-5">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Anda Mungkin Juga Suka</span></h2>
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel related-carousel">
                    <?php while ($row2 = $cek2->fetchArray()) { ?>
                    <div class="product-item bg-light">
                        <div class="product-img position-relative overflow-hidden">
                            <a href="detail.php?id=<?= $row2['id_barang'] ?>">
                                <img class="img-fluid w-100" src="img/<?= $row2['gambar'] ?>" alt="<?= $row2['gambar'] ?>">
                            </a>
                        </div>
                        <div class="text-center py-4">
                            <a class="h6 text-decoration-none text-truncate" href=""><?= $row2['nama'] ?></a>
                            <div class="d-flex align-items-center justify-content-center mt-2">
                                <?php $row2['harga'] = number_format($row2['harga'], 0, ',', '.') ?>
                                <h5>Rp <?= $row2['harga'] ?></h5>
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
        </div>
    </div>
    <!-- Products End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-secondary mt-5 pt-5">
        <div class="row border-top mx-xl-5 py-4" style="border-color: rgba(256, 256, 256, .1) !important;">
            <div class="col-md-6 px-xl-0">
                <p class="mb-md-0 text-center text-md-left text-secondary">
                    &copy; <a class="text-primary" href="https://thriftstore.wuaze.com">Domain</a>. All Rights Reserved. Designed
                    by
                    <a class="text-primary" href="">Egi Seto</a>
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