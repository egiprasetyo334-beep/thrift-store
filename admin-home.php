<?php
include 'koneksi.php';
$id_user = $_SESSION['id_user'];

$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    ORDER BY id_barang DESC
");

$cek2 = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE user_id = '$id_user'
    ORDER BY id_barang DESC
");

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Beranda</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Selamat Datang, <?= $_SESSION['nama_pengguna'] ?></li>
        </ol>
        <div class="row">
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
                                <th>Nama</th>
                                <th>Gambar</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Penjual</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek->fetchArray()) { ?>
                            <tr>
                              <td><?= ++$no ?></td>
                              <td><?= $row['nama'] ?></td>
                              <td><img src="./img/<?= $row['gambar'] ?>" width="100"><img src="./img/<?= $row['gambar2'] ?>" width="100"></td>
                                <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                              <td>Rp <?= $row['harga'] ?></td>
                              <td><?= $row['stok'] ?></td>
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
<?php }} ?>

<?php if (isset($_SESSION['role'])) {
     if ($_SESSION['role'] == 'Penjual') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-earth-asia"></i> Toko Anda</h1>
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
                                <th>No</th>
                                <th>Nama</th>
                                <th>Gambar</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php while ($row = $cek2->fetchArray()) { ?>
                            <tr>
                                <td><?= ++$no ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><img src="./img/<?= $row['gambar'] ?>" width="100"><img src="./img/<?= $row['gambar2'] ?>" width="100"></td>
                                <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                                <td>Rp <?= $row['harga'] ?></td>
                                <td><?= $row['stok'] ?></td>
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
<?php }} ?>