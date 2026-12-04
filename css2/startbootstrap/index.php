<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['role'])) {
  header('Location:login.php');
  exit();
}
if (!isset($_SESSION['bahasa'])) {
  header('Location: login.php');
  exit();
}

$no = 0;
$no2 = 0;
$no3 = 0;

if ($_SESSION['role'] == 'Admin') {
    $role = 'Admin';
} else {
    $role = 'Pengguna';
}

// $hasil = "";
?>

<!DOCTYPE php>
<php lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>E-Library | Peminjaman Buku</title>
        <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php if ($_SESSION['role'] == 'Admin') {
        if ($_SESSION['bahasa'] == 'English') { ?>
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">E-Library</a>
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
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="settings2.php"><i class="fa-solid fa-gear"></i> Settings</a></li>
                        <li><a class="dropdown-item" href="?page=activity_log"><i class="fa-solid fa-clock-rotate-left"></i> Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="logout.php" onclick="return confirm('Are you sure you want to leave?')"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">

                            
                            <div class="sb-sidenav-menu-heading">User Page</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fa-sharp-duotone fa-solid fa-house"></i></div>
                                Home
                            </a>
                            <a class="nav-link" href="?page=kelola_buku">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                Manage Books
                            </a>
                            <a class="nav-link" href="?page=kelola_akun">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-circle-user"></i></div>
                                Manage Accounts
                            </a>
                            <a class="nav-link" href="?page=daftar_pinjaman">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                                List of Borrowed Books
                            </a>
                            <a class="nav-link" href="?page=daftar_peminjam">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-user-group"></i></div>
                                List of Borrowers
                            </a>
                            <a class="nav-link" href="?page=histori_peminjaman">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                History
                            </a>
                            
                            
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?= $_SESSION['role'] ?> <?= $_SESSION['nama_pengguna'] ?>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">

                <?php if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                } else {
                    $page = 'home';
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
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <?php } ?>
        <?php } ?>

        <?php if ($_SESSION['role'] == 'Admin') {
            if ($_SESSION['bahasa'] == 'Indonesia') { ?>
            <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
                <!-- Navbar Brand-->
                <a class="navbar-brand ps-3" href="index.php">E-Perpus</a>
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
                <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                    <div class="input-group">
                        <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                        <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </form>
                <!-- Navbar-->
                <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="settings2.php"><i class="fa-solid fa-gear"></i> Pengaturan</a></li>
                            <li><a class="dropdown-item" href="?page=activity_log"><i class="fa-solid fa-clock-rotate-left"></i> Log Aktivitas</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <li><a class="dropdown-item" href="logout.php" onclick="return confirm('Anda yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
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
                                <a class="nav-link" href="index.php">
                                    <div class="sb-nav-link-icon"><i class="fa-sharp-duotone fa-solid fa-house"></i></div>
                                    Halaman Utama
                                </a>
                                <a class="nav-link" href="?page=kelola_buku">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                    Kelola Buku
                                </a>
                                <a class="nav-link" href="?page=kelola_akun">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-circle-user"></i></div>
                                    Kelola Akun
                                </a>
                                <a class="nav-link" href="?page=daftar_pinjaman">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></div>
                                    Daftar Buku Dipinjam
                                </a>
                                <a class="nav-link" href="?page=daftar_peminjam">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-user-group"></i></div>
                                    Daftar Peminjam
                                </a>
                                <a class="nav-link" href="?page=histori_peminjaman">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                    Histori Peminjaman
                                </a>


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
                        $page = 'home';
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
            <script src="js/scripts.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
            <script src="assets/demo/chart-area-demo.js"></script>
            <script src="assets/demo/chart-bar-demo.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
            <script src="js/datatables-simple-demo.js"></script>
            <?php } ?>
            <?php } ?>
      

        <?php if ($_SESSION['role'] == 'User') {
        if ($_SESSION['bahasa'] == 'Indonesia') { ?>
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">E-Perpus</a>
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
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="settings2.php"><i class="fa-solid fa-gear"></i> Pengaturan</a></li>
                    <!-- <li><a class="dropdown-item" href="?page=activity_log"><i class="fa-solid fa-clock-rotate-left"></i> Log Aktivitas</a></li> -->
                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item" href="logout.php" onclick="return confirm('Anda yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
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
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fa-sharp-duotone fa-solid fa-house"></i></div>
                            Beranda
                        </a>
                        <a class="nav-link" href="?page=pinjam_buku">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-book-open"></i></i></div>
                            Daftar Buku
                        </a>
                        <a class="nav-link" href="?page=buku_favorit">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-bookmark"></i></div>
                            Buku Favorit
                        </a>
                        <a class="nav-link" href="?page=daftar_pinjaman">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></i></div>
                            Daftar Buku Dipinjam
                        </a>
                        <a class="nav-link" href="?page=daftar_peminjam">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-group"></i></div>
                            Daftar Peminjam
                        </a>
                        <a class="nav-link" href="?page=histori_peminjaman">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                            Histori Peminjaman
                        </a>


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
                $page = 'home';
            }
            include $page . '.php';
            ?>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy;Egi Seto 2025</div>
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
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <?php } ?>
        <?php } ?>

    <?php if ($_SESSION['role'] == 'User') {
        if ($_SESSION['bahasa'] == 'English') { ?>
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">E-Library</a>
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
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="settings2.php"><i class="fa-solid fa-gear"></i> Settings</a></li>
                    <li><a class="dropdown-item" href="?page=activity_log"><i class="fa-solid fa-clock-rotate-left"></i> Activity Log</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item" href="logout.php" onclick="return confirm('Are you sure you want to leave?')"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a></li>
                </ul>
            </li>
        </ul>
                    </nav>
                    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">


                        <div class="sb-sidenav-menu-heading">User Page</div>
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fa-sharp-duotone fa-solid fa-house"></i></div>
                            Home
                        </a>
                        <a class="nav-link" href="?page=pinjam_buku">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-book-open"></i></i></div>
                            Books List
                        </a>
                        <a class="nav-link" href="?page=buku_favorit">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-bookmark"></i></div>
                            Favorite Book
                        </a>
                        <a class="nav-link" href="?page=daftar_pinjaman">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-arrow-left"></i></i></div>
                            List of Borrowed Books
                        </a>
                        <a class="nav-link" href="?page=daftar_peminjam">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-group"></i></div>
                            List of Borrowers
                        </a>
                        <a class="nav-link" href="?page=histori_peminjaman">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                            History
                        </a>


                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <?= $_SESSION['role'] ?> <?= $_SESSION['nama_pengguna'] ?>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">

            <?php if (isset($_GET['page'])) {
                $page = $_GET['page'];
            } else {
                $page = 'home';
            }
            include $page . '.php';
            ?>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy;Egi Seto 2025</div>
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
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        <?php } ?>
        <?php } ?>
    </body>
</php>
