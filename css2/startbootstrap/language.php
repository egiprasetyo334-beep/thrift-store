<?php
include 'koneksi.php';
$cek = $data->query("SELECT * FROM bahasa");
$cek2 = $data->query("SELECT bahasa.*, user.* FROM user
  JOIN bahasa ON user.id_bahasa = bahasa.id_bahasa
  WHERE user.id_user = '$_SESSION[id_user]'
");
$row2 = $cek2->fetchArray();

if (isset($_POST['ganti'])) {
    $id = $_POST['id_bahasa'];
    if ($id == 1) {
        $_SESSION['bahasa'] = 'Indonesia';
        $data->exec("UPDATE user SET id_bahasa = '$id' WHERE id_user = '$_SESSION[id_user]'");
        echo "<script>alert('Language succefully changed!')</script>";
    } else if ($id == 2) {
        $_SESSION['bahasa'] = 'English';
        $data->exec("UPDATE user SET id_bahasa = '$id' WHERE id_user = '$_SESSION[id_user]'");
        echo "<script>alert('Bahasa berhasil diganti!')</script>";
    } else {
        echo "<script>alert('Bahasa gagal diganti!')</script>";
    }
  // if ($row2['nama_bahasa'] == 'Indonesia') {
  //   $_SESSION['bahasa'] = 'Indonesia';
  // } else if ($row2['nama_bahasa'] == 'English') {
  //   $_SESSION['bahasa'] = 'English';
  // }
}

?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Pengaturan Bahasa</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Selamat Datang, <?= $_SESSION['nama_pengguna'] ?></li>
        </ol>
        <div class="row">
            <!-- <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">Primary Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">Warning Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">Success Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">Danger Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div> -->
            <div class="card mb-4">
                <div class="card-header">
                  <i class="fa-solid fa-book"></i>
                    Daftar Buku
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Bahasa</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek->fetchArray()) { ?>
                            <tr>
                              <td><?= ++$no ?></td>
                              <td><?= $row['nama_bahasa'] ?></td>
                              <td>
                                <form method="post">
                                  <input type="hidden" name="id_bahasa" value="<?= $row['id_bahasa'] ?>">
                                  <button class="btn btn-primary" name="ganti">Ganti Bahasa</button>
                                </form>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'English') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Language</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Welcome, <?= $_SESSION['nama_pengguna'] ?></li>
        </ol>
        <div class="row">
            <!-- <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">Primary Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">Warning Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">Success Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">Danger Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div> -->
            <div class="card mb-4">
                <div class="card-header">
                  <i class="fa-solid fa-book"></i>
                    Language List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>language</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek->fetchArray()) { ?>
                            <tr>
                              <td><?= ++$no ?></td>
                              <td><?= $row['nama_bahasa'] ?></td>
                              <td>
                                <form method="post">
                                  <input type="hidden" name="id_bahasa" value="<?= $row['id_bahasa'] ?>">
                                  <button class="btn btn-primary" name="ganti">Switch Language</button>
                                </form>
                              </td>
                            </tr>
                          <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>