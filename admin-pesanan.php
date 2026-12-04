<?php
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Anda belum login!'); location.href='login.php';</script>";
}

$id_user = $_SESSION['id_user'];
$status = $_GET['status'];

$cek = $data->query("SELECT chekout.*, barang.*, user.* FROM chekout
  JOIN barang ON chekout.barang_id = barang.id_barang
  JOIN user ON chekout.user_chekout_id = user.id_user
  WHERE status = '$status' AND user.id_user = '$id_user'
  ORDER BY id_chekout DESC
");

// $cek = $data->query("SELECT user.*, chekout.* FROM barang
//   JOIN user ON barang.user_id = user.id_user
//   WHERE chekout.status = '$status'
//   ORDER BY id_barang DESC
// ");
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Pesanan Anda</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Selamat Datang, <?= $_SESSION['nama_pengguna'] ?></li>
        </ol>
        <div class="row">
            <div class="card mb-4">
                <div class="card-header">
                  <i class="fa-solid fa-book"></i>
                    Daftar Barang
                </div>
                <div class="card-body">
                    <table id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Gambar</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Nama Pemesan</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek->fetchArray()) { ?>
                            <tr>
                                <td><?= $row['nama'] ?></td>
                                <td><img src="./img/<?= $row['gambar'] ?>" width="100"><img src="./img/<?= $row['gambar2'] ?>" width="100"></td>
                                <?php $row['total'] = $row['harga'] * $row['jumlah'] ?>
                                <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                                <td>Rp <?= $row['harga'] ?></td>
                                <td><?= $row['jumlah'] ?></td>
                                <?php $row['total'] = number_format($row['total'], 0, ',', '.') ?>
                                <td>Rp <?= $row['total'] ?></td>
                                <td><?= $row['nama_pengguna'] ?></td>
                                <td>
                                    <a class="btn btn-primary" href="?page=admin-detail&id=<?= $row['id_barang'] ?>"><i class="fa-solid fa-circle-info"></i></a>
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