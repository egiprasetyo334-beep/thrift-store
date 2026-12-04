<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM user WHERE id_user = '$_SESSION[id_user]'");
$row = $cek->fetchArray();

if (isset($_POST['edit'])) {
    $id = $_SESSION['id_user'];
    $nama_depan = $_POST['nama_depan'];
    $nama_belakang = $_POST['nama_belakang'];
    $nama_pengguna = $nama_depan . ' ' . $nama_belakang;
    $username = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $alamat = $_POST['alamat'];
    if ($password == $confirm_password) {

      $data->exec("UPDATE user SET nama_depan = '$nama_depan', nama_belakang = '$nama_belakang', nama_pengguna = '$nama_pengguna', username = '$username', password = '$password', alamat = '$alamat' WHERE id_user = '$id'");
      $_SESSION['nama_pengguna'] = $nama_pengguna;
      echo "<script>alert('Data berhasil diubah!')</script>";
    } else {
      echo "<script>alert('Password salah!')</script>";
    }
}

     if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Account Settings</h3>
                      <a style="text-align:right" class="nav-link" href="?page=settings">
                          <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-rotate-right"></i> Refresh</div>
                      </a>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="inputFirstName" name="nama_depan" type="text" value="<?= $row['nama_depan'] ?>" />
                                        <label for="inputFirstName">First name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input class="form-control" id="inputLastName" name="nama_belakang" type="text" value="<?= $row['nama_belakang'] ?>" />
                                        <label for="inputLastName">Last name</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputEmail" type="email" name="email" value="<?= $row['username'] ?>" />
                                <label for="inputEmail">Email address</label>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="inputPassword" type="password" name="password" value="<?= $row['password'] ?>" />
                                        <label for="inputPassword">Password</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="inputPasswordConfirm" type="password" name="confirm_password" value="<?= $row['password'] ?>" />
                                        <label for="inputPasswordConfirm">Confirm Password</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputAddress" type="text" name="alamat" value="<?= $row['alamat'] ?>" />
                                <label for="inputAddress">Address</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="edit">Change Data</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Pengaturan Akun</h3>
                      <a style="text-align:right" class="nav-link" href="?page=settings">
                          <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-rotate-right"></i> Refresh</div>
                      </a>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="inputFirstName" name="nama_depan" type="text" value="<?= $row['nama_depan'] ?>" />
                                        <label for="inputFirstName">Nama depan</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input class="form-control" id="inputLastName" name="nama_belakang" type="text" value="<?= $row['nama_belakang'] ?>" />
                                        <label for="inputLastName">Nama belakang</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputEmail" type="email" name="email" value="<?= $row['username'] ?>" />
                                <label for="inputEmail">Alamat email</label>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="inputPassword" type="password" name="password" value="<?= $row['password'] ?>" />
                                        <label for="inputPassword">Password</label>
                                        <i class="fa fa-eye eye-icon" onclick="showHide()" id="toggle-password"></i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3 mb-md-0">
                                        <input class="form-control" id="inputPasswordConfirm" type="password" name="confirm_password" value="<?= $row['password'] ?>" />
                                        <label for="inputPasswordConfirm">Konfirmasi Password</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputAddress" type="text" name="alamat" value="<?= $row['alamat'] ?>" />
                                <label for="inputAddress">Alamat</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="edit">Ubah Data</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="js/showHide.js"></script>
<script src="js/showHide2.js"></script>
<?php } ?>