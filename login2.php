<?php
include 'koneksi.php';
session_start();
$id = $_GET['id'];

// $cek = $data->query("SELECT * FROM user");
// while ($row = $cek->fetchArray()) {
//     echo $row['username'] . ". ";
//     echo $row['password'] . ", <br>";
// }

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = $data->query("SELECT * FROM user WHERE username = '$username' AND password = '$password'");
    $cek2 = $data->query("SELECT * FROM user WHERE username = '$username'");

    $row = $cek->fetchArray();
    $row2 = $cek2->fetchArray();

    if ($row) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['nama_pengguna'] = $row['nama_pengguna'];
        if ($row['role'] == 'Admin') {
            header("location:admin.php");
        } else if ($row['role'] == 'User' || $row['role'] == 'Penjual') {
            header("location:detail.php?id=$id");
        }
    } else if ($row2) {
         echo "<script>alert('Password salah!')</script>";
    } else {
         echo "<script>alert('Username tidak ditemukan!')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Login - Thrift-Store</title>
        <link rel="icon" href="img/0.png" type="image/x-icon">
        <link href="css2/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Login</h3></div>
                                    <div class="card-body">
                                        <form method="post">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="username" id="inputEmail" type="email" placeholder="name@example.com" />
                                                <label for="inputEmail">Alamat Email</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="password" id="inputPassword" type="password" placeholder="Password" />
                                                <label for="inputPassword">Password</label>
                                                <!-- <i class="fa fa-eye-slash eye-icon" onclick="showHide()" id="toggle-password"></i> -->
                                            </div>
                                            <!-- <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" onclick="showHide()" id="showPassword" />
                                                <label class="form-check-label" for="showPassword">Show Password</label>
                                            </div> -->
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" onclick="showHide()" id="showPassword" />
                                                <label class="form-check-label" for="showPassword">Tampilkan Password</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="password.php"></a>
                                                <!-- <a class="btn btn-primary" href="index.php">Login</a> -->
                                                <button class="btn btn-primary" type="submit" name="login">Log In</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small">Belum punya akun? <a href="register.php">Daftar!</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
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
        <script src="js/showHide.js"></script>
        <!-- <script src="js/showHide2.js"></script> -->
    </body>
</html>
