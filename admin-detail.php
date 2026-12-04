<?php
include 'koneksi.php';

$id = $_GET['id'];
$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE id_barang = '$id'
    ORDER BY id_barang DESC
");
$row = $cek->fetchArray();

?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Detail Barang</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="admin.php?page=admin-home">Beranda</a> / Detail Barang</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <h2><i class="fa-solid fa-file-lines"></i> <?= $row['nama'] ?></h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <img style="width:100%" src="img/<?= $row['gambar'] ?>" alt="<?= $row['nama'] ?>" class="img-fluid">
                    </div>
                    <div class="col-md-8">
                        <!-- <h2><?= $row['nama_buku'] ?></h2> -->
                        <p><details>
                            <summary>Gambar 2</summary>
                            <div class="sb-nav-link-icon"><img src="img/<?= $row['gambar2'] ?>" alt="<?= $row['nama'] ?>" class="img-fluid"></div>
                        </a>
                        </details></p>
                        <p><strong>Penjual :<br></strong> <?= $row['nama_pengguna'] ?></p>
                        <p><strong>Stok :<br></strong> <?= $row['stok'] ?></p>
                        <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                        <p><strong>Harga :<br></strong> Rp <?= $row['harga'] ?></p>
                        <p><strong>Kategori :<br></strong> <?= $row['kategori'] ?></p>
                        <p><strong>Deskripsi :<br></strong> <?= $row['deskripsi'] ?></p>
                        <p><strong>Deskripsi Panjang :<br></strong> <?= $row['deskripsi_panjang'] ?></p>
                    </div>
                    <a href="admin.php?page=admin-home" class="btn btn-primary">🠈 Halaman Utama</a>
                </div>
            </div>
        </div>
    </div>
</main>