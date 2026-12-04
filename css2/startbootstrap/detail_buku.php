<?php
include 'koneksi.php';

$id = $_GET['id'];
$cek = $data->query("SELECT * FROM buku WHERE id_buku = '$id'");
$row = $cek->fetchArray();

if ($_SESSION['role'] == 'Admin') {
    if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Book Info</h1>
          <ol class="breadcrumb mb-4">
              <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php?page=kelola_buku">Manage Books</a> | Book Detail</li>
          </ol>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fa-solid fa-book"></i> <?= $row['nama_buku'] ?></h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img style="width:100%" src="assets/img/<?= $row['gambar2'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <p><details>
                            <summary>Cover</summary>
                            <div class="sb-nav-link-icon"><img src="assets/img/<?= $row['gambar_buku'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid"></div>
                        </a>
                        </details></p>
                        <p><strong>Genre :<br></strong> <?= $row['kategori_buku'] ?></p>
                        <p><strong>Stock :<br></strong> <?= $row['stok_buku'] ?></p>
                        <p><strong>Author :<br></strong> <?= $row['nama_penulis'] ?></p>
                        <p><strong>Description :<br></strong> <?= $row['deskripsi_buku'] ?></p>
                        <p><strong>Publication Year :<br></strong> <?= $row['tahun_terbit'] ?></p>
                        <p><strong>Synopsis :<br></strong> <?= $row['sinopsis'] ?></p>
                    </div>
                    <a href="index.php?page=kelola_buku" class="btn btn-primary">🠈 Back</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>
<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Book Info</h1>
          <ol class="breadcrumb mb-4">
              <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php?page=kelola_buku">Manage Books</a> | Book Detail</li>
          </ol>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fa-solid fa-book"></i> <?= $row['nama_buku'] ?></h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img style="width:100%" src="assets/img/<?= $row['gambar2'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <p><details>
                            <summary>Cover</summary>
                            <div class="sb-nav-link-icon"><img src="assets/img/<?= $row['gambar_buku'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid"></div>
                        </a>
                        </details></p>
                        <p><strong>Genre :<br></strong> <?= $row['kategori_buku'] ?></p>
                        <p><strong>Stock :<br></strong> <?= $row['stok_buku'] ?></p>
                        <p><strong>Author :<br></strong> <?= $row['nama_penulis'] ?></p>
                        <p><strong>Description :<br></strong> <?= $row['deskripsi_buku'] ?></p>
                        <p><strong>Publication Year :<br></strong> <?= $row['tahun_terbit'] ?></p>
                        <p><strong>Synopsis :<br></strong> <?= $row['sinopsis'] ?></p>
                    </div>
                    <a href="index.php?page=kelola_buku" class="btn btn-primary">🠈 Back</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>
<?php } ?>

<?php if ($_SESSION['role'] == 'User') {
    if ($_SESSION['bahasa'] == 'English') { ?>
  <main>
      <div class="container-fluid px-4">
          <h1 class="mt-4">Info Lengkap Buku</h1>
          <ol class="breadcrumb mb-4">
              <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php?page=pinjam_buku">Books List</a> | Book Detail</li>
          </ol>
          <div class="card mb-4">
              <div class="card-header">
                    <h2><i class="fa-solid fa-file-lines"></i> <?= $row['nama_buku'] ?></h2>
              </div>
              <div class="card-body">
                  <div class="row">
                      <div class="col-md-4">
                          <img style="width:100%" src="assets/img/<?= $row['gambar2'] ?>" alt="<?= $row['nama_buku'] ?>">
                      </div>
                      <div class="col-md-8">
                          <p><details>
                              <summary>Cover</summary>
                              <div class="sb-nav-link-icon"><img src="assets/img/<?= $row['gambar_buku'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid"></div>
                          </a>
                          </details></p>
                          <p><strong>Genre :<br></strong> <?= $row['kategori_buku'] ?></p>
                          <p><strong>Stock :<br></strong> <?= $row['stok_buku'] ?></p>
                          <p><strong>Author :<br></strong> <?= $row['nama_penulis'] ?></p>
                          <p><strong>Description :<br></strong> <?= $row['deskripsi_buku'] ?></p>
                          <p><strong>Publication Year :<br></strong> <?= $row['tahun_terbit'] ?></p>
                          <p><strong>Synopsis :<br></strong> <?= $row['sinopsis'] ?></p>
                      </div>
                      <a href="index.php?page=pinjam_buku" class="btn btn-primary">🠈 Back</a>
                  </div>
              </div>
          </div>
      </div>
  </main>
<?php } ?>
<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Info Buku</h1>
          <ol class="breadcrumb mb-4">
              <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php?page=pinjam_buku">Daftar Buku</a> | Detail Buku</li>
          </ol>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fa-solid fa-book"></i> <?= $row['nama_buku'] ?></h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img style="width:100%" src="assets/img/<?= $row['gambar2'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <p><details>
                            <summary>Sampul</summary>
                            <div class="sb-nav-link-icon"><img src="assets/img/<?= $row['gambar_buku'] ?>" alt="<?= $row['nama_buku'] ?>" class="img-fluid"></div>
                        </a>
                        </details></p>
                        <p><strong>Genre :<br></strong> <?= $row['kategori_buku'] ?></p>
                        <p><strong>Stok :<br></strong> <?= $row['stok_buku'] ?></p>
                        <p><strong>Pengarang :<br></strong> <?= $row['nama_penulis'] ?></p>
                        <p><strong>Deskripsi :<br></strong> <?= $row['deskripsi_buku'] ?></p>
                        <p><strong>Tahun Terbit :<br></strong> <?= $row['tahun_terbit'] ?></p>
                        <p><strong>Sinopsis :<br></strong> <?= $row['sinopsis'] ?></p>
                    </div>
                    <a href="index.php?page=pinjam_buku" class="btn btn-primary">🠈 Kembali</a>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>
<?php } ?>