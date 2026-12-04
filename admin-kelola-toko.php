<?php
include 'koneksi.php';
$id_user = $_SESSION['id_user'];

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Anda belum login!'); location.href='login.php';</script>";
} else if ($_SESSION['role'] != 'Penjual') {
    if ($_SESSION['role'] == 'User') {
        echo "<script>alert('Anda bukan penjual!'); location.href='index.php';</script>";
    } else if ($_SESSION['role'] == 'Admin') {
        echo "<script>alert('Anda adalah admin!'); location.href='admin.php';</script>";
    }
}

$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE user_id = '$id_user'
");
// $row = $cek->fetchArray();
// echo $row['nama']. "<br>";
// echo $row['role']. "<br>";

if (isset($_POST['hapus'])) {
    $id_barang = $_POST['id_barang'];
    $data->exec("DELETE FROM barang WHERE id_barang = '$id_barang'");
}

if (isset($_POST['hapus_semua'])) {
    $data->exec("DELETE FROM barang WHERE user_id = '$id_user'");
}
if (isset($_SESSION['role'])) {
if ($_SESSION['role'] == 'Penjual') {
?>
    
<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4"><i class="fa-solid fa-shop"></i> Toko Anda</h1>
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
                            <!-- <th>No</th> -->
                            <th>Nama</th>
                            <th>Gambar</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <!-- <td><?= ++$no ?></td> -->
                            <td><?= $row['nama'] ?></td>
                            <td><img src="img/<?= $row['gambar'] ?>" width="100"><img src="img/<?= $row['gambar2'] ?>" width="100"></td>
                            <td><?= $row['stok'] ?></td>
                            <?php if ($row['kategori'] == 'Pria' || $row['kategori'] == 'Wanita' || $row['kategori'] == 'Anak') { ?> 
                            <td>Pakaian <?= $row['kategori'] ?></td>
                            <?php } else { ?>
                            <td><?= $row['kategori'] ?></td>
                            <?php } ?>
                            <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                            <td>Rp <?= $row['harga'] ?></td>
                            <td>
                                <form method="post">
                                    <a class="btn btn-primary" href="admin.php?page=admin-detail-2&id=<?= $row['id_barang'] ?>" style="margin-bottom: 5px"><i class="fa-solid fa-circle-info"></i></a><br>
                                    <a class="btn btn-primary" href="admin.php?page=admin-edit&id=<?= $row['id_barang'] ?>" style="margin-bottom: 5px"><i class="fa-solid fa-pen-to-square"></i></a><br>
                                    <input type="hidden" name="id_barang" value="<?= $row['id_barang'] ?>">
                                    <button class="btn btn-primary" name="hapus" onclick="return confirm('Anda yakin ingin menghapus barang ini?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </td>
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                    <form method="post">
                        <a href="admin.php?page=admin-tambah-barang" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Barang</a>
                        <button name="hapus_semua" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus semua barang?')"><i class="fa-solid fa-trash-can"></i> Hapus Semua Barang</button>
                    </form>
                </div>
            </div>
        </div>
</main>
<?php }} ?>