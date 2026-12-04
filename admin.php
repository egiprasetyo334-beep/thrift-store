<?php
include 'koneksi.php';
session_start();

$no = 0;
$no2 = 0;
$no3 = 0;

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Login dulu!'); location.href='login.php';</script>";
}

$cek = $data->query("SELECT * FROM user WHERE role = 'Penjual'");

if ($_SESSION['role'] == 'Admin') {
    $role = 'Admin';
} else {
    $role = 'Pengguna';
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}

$cek6 = $data->query("SELECT * FROM user WHERE id_user = 8");
?>

<!DOCTYPE php>
<php lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Thrift-Store | Marketplace Barang Bekas</title>
    	<link href="img/0.ico" rel="icon" type="image/x-icon">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">

        <?php if ($_SESSION['role'] == 'Admin') { ?>
            <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
                <!-- Navbar Brand-->
                <a class="navbar-brand ps-3" href="index.php">Thrift - Store</a>
                <!-- Sidebar Toggle-->
                <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
                <?php
                  if (date("H : i", time() + 60 * 60 * 7) > "12 : 00") {
                      $jam = "PM";
                  } else if (date("H : i", time() + 60 * 60 * 7) < "12 : 00") {
                      $jam = "AM";
                  } ?>
                  <label class="navbar-brand ps-3"><?= date("H:i", time() + 60 * 60 * 7) ?> <?= $jam ?></label>
                    <!-- <div id="clock"></div> -->
                <!-- Navbar Search-->
                <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0" method="get" action="shop.php">
                    <div class="input-group">
                        <input class="form-control" type="search" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" name="q" />
                        <button class="btn btn-primary" id="btnNavbarSearch" type="submit" name="search"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <!-- Navbar-->
                <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <!-- <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-circle-user"></i> Profil</a></li> -->
                            <li><span class="dropdown-item">Selamat Datang <?= $_SESSION['role'] ?>, <?= $_SESSION['nama_pengguna'] ?></span></li>
                            <hr class="dropdown-divider" />
                            <li>
                                <form method="post" style="margin-bottom: 0">
                                    <button class="dropdown-item" name="logout" onclick="return confirm('Anda yakin ingin keluar?')" style="color: red"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>
            <div id="layoutSidenav">
                <div id="layoutSidenav_nav">
                    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                        <div class="sb-sidenav-menu">
                            <div class="nav">


                                <div class="sb-sidenav-menu-heading">Halaman Pengguna</div>
                                <a class="nav-link" href="admin.php">
                                    <div class="sb-nav-link-icon"><i class="fa-sharp-duotone fa-solid fa-house"></i></div>
                                    Beranda
                                </a>
                                <a class="nav-link" href="?page=admin-kelola-akun">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div>
                                    Kelola Akun
                                </a>
                                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                                    Toko Penjual
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                    <nav class="sb-sidenav-menu-nested nav">
                                        <?php while ($row = $cek->fetchArray()) { ?>
                                            <a class="nav-link" href="?page=admin-kelola-toko-2&id=<?= $row['id_user'] ?>"><?= $row['nama_pengguna'] ?></a>
                                        <?php } ?>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="sb-sidenav-footer">
                            <div class="small">Masuk sebagai:</div>
                            <?= $role ?> <?= $_SESSION['nama_pengguna'] ?>
                        </div>
                    </nav>
                </div>
                <div id="layoutSidenav_content">

                    <?php if (isset($_GET['page'])) {
                        $page = $_GET['page'];
                    } else {
                        $page = 'admin-home';
                    }
                    include $page . '.php';
                    ?>

                    <footer class="py-4 bg-light mt-auto">
                        <div class="container-fluid px-4">
                            <div class="d-flex align-items-center justify-content-between small">
                                <div class="text-muted">Copyright &copy; Egi Seto 2025</div>
                                <div>
                                    <a href="#">Privacy Policy</a>
                                    &middot;
                                    <a href="#">Terms &amp; Conditions</a>
                                </div>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
            <script src="admin/js/scripts.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
            <script src="admin/assets/demo/chart-area-demo.js"></script>
            <script src="admin/assets/demo/chart-bar-demo.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
            <script src="admin/js/datatables-simple-demo.js"></script>
            <?php } ?>
      

        <?php if ($_SESSION['role'] == 'Penjual') { ?>
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">Thrift - Store</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <?php
              if (date("H : i", time() + 60 * 60 * 7) > "12 : 00") {
                  $jam = "PM";
              } else if (date("H : i", time() + 60 * 60 * 7) < "12 : 00") {
                  $jam = "AM";
              } ?>
              <label class="navbar-brand ps-3"><?= date("H:i", time() + 60 * 60 * 7) ?> <?= $jam ?></label>
        <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0" method="get" action="shop.php">
                <div class="input-group">
                    <input class="form-control" type="search" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" name="q" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="submit" name="search"><i class="fas fa-search"></i></button>
                </div>
            </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <!-- <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-circle-user"></i> Profil</a></li> -->
                    <li><span class="dropdown-item">Selamat Datang <?= $_SESSION['role'] ?>, <?= $_SESSION['nama_pengguna'] ?></span></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <form method="post" style="margin-bottom: 0">
                            <button class="dropdown-item" name="logout" onclick="return confirm('Anda yakin ingin keluar?')" style="color: red"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
        </nav>
        <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">


                        <div class="sb-sidenav-menu-heading">Halaman Pengguna</div>
                        <a class="nav-link" href="admin.php">
                            <div class="sb-nav-link-icon"><i class="fa-sharp-duotone fa-solid fa-house"></i></div>
                            Beranda
                        </a>
                        <!-- <a class="nav-link" href="?page=admin-kelola-toko">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-shop"></i></div>
                            Toko Anda
                        </a> -->
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-shop"></i></div>
                            Kelola Toko
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="?page=admin-kelola-toko">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-box-archive"></i></div>
                                    Barang
                                </a>
                                <a class="nav-link" href="?page=admin-tambah-barang">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-plus"></i></div>
                                    Tambah Barang
                                </a>
                            </nav>
                        </div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                            Daftar Penjualan
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="?page=admin-penjualan-belum-setuju">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-exclamation"></i></div>
                                    Belum Disetujui
                                </a>
                                <a class="nav-link" href="?page=admin-penjualan-dikonfirmasi">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-xmark"></i></div>
                                    Belum Dibayar
                                </a>
                                <a class="nav-link" href="?page=admin-penjualan-sudah-bayar">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-check"></i></div>
                                    Sudah Dibayar
                                </a>
                                <a class="nav-link" href="?page=admin-penjualan-selesai">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                    Histori Penjualan
                                </a>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Masuk sebagai:</div>
                    <?= $role ?>, <?= $_SESSION['nama_pengguna'] ?>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">

            <?php if (isset($_GET['page'])) {
                $page = $_GET['page'];
            } else {
                $page = 'admin-home';
            }
            include $page . '.php';
            ?>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy;Thrift Store 2025</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="admin/js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="admin/assets/demo/chart-area-demo.js"></script>
        <script src="admin/assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="admin/js/datatables-simple-demo.js"></script>
        <script src="admin/js/clock.js"></script>
        <?php } ?>
    </body>
</php>
