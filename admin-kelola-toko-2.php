<?php
include 'koneksi.php';
$id = $_GET['id'];
$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE user_id = '$id'
");
$row = $cek->fetchArray();

// while ($row2 = $cek->fetchArray(SQLITE3_ASSOC)) {
//     print_r($row2);
// }

// $cek2 = $data->query("SELECT * FROM barang");
// while ($row2 = $cek2->fetchArray(SQLITE3_ASSOC)) {
//     print_r($row2);
// }

?>

<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4"><i class="fa-solid fa-shop"></i> Toko <?= $row['nama_pengguna'] ?></h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=admin-home">Beranda</a> | Toko</li>
  </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-book"></i>
                Tabel Barang
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Gambar</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><img src="img/<?= $row['gambar'] ?>" width="100"><img src="img/<?= $row['gambar2'] ?>" width="100"></td>
                            <td><?= $row['stok'] ?></td>
                            <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                            <td>Rp <?= $row['harga'] ?></td>
                            <td>
                                <a class="btn btn-primary" href="?page=admin-detail-2&id=<?= $row['id_barang'] ?>&id_user=<?= $id ?>"><i class="fa-solid fa-circle-info"></i></a>
                            </td>
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                </div>
            </div>
        </div>
</main>