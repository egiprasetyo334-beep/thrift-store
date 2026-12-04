<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM buku");
$row = $cek->fetchArray();
if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Dashboard</h1>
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
                    Books List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>Cover</th>
                                <th>Genres</th>
                                <th>Stock</th>
                                <th>Author</th>
                                <th>Publication Year</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek->fetchArray()) { ?>
                            <tr>
                              <td><?= ++$no ?></td>
                              <td><?= $row['nama_buku'] ?></td>
                              <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                              <td><?= $row['kategori_buku'] ?></td>
                              <td><?= $row['stok_buku'] ?></td>
                              <td><?= $row['nama_penulis'] ?></td>
                              <td><?= $row['tahun_terbit'] ?></td>
                              <td>
                                <a class="btn btn-primary" href="?page=detail_buku3&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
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

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Beranda</h1>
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
                                <th>Judul</th>
                                <th>Sampul</th>
                                <th>Genre</th>
                                <th>Stok</th>
                                <th>Pengarang</th>
                                <th>Tahun Terbit</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek->fetchArray()) { ?>
                            <tr>
                              <td><?= ++$no ?></td>
                              <td><?= $row['nama_buku'] ?></td>
                              <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                              <td><?= $row['kategori_buku'] ?></td>
                              <td><?= $row['stok_buku'] ?></td>
                              <td><?= $row['nama_penulis'] ?></td>
                              <td><?= $row['tahun_terbit'] ?></td>
                              <td>
                                <a class="btn btn-primary" href="?page=detail_buku3&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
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