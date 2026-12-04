<?php
include 'koneksi.php';
$id_user = $_SESSION['id_user'];

$cek = $data->query("SELECT * FROM chekout
    JOIN user ON chekout.user_chekout_id = user.id_user
    JOIN barang ON chekout.barang_id = barang.id_barang
    WHERE status = 'Dikonfirmasi' AND barang.user_id = '$id_user'
");

if (isset($_POST['setuju'])) {
    $barang_id = $_POST['id_barang'];
    $data->exec("UPDATE chekout SET status = 'Sudah Bayar' WHERE id_chekout = '$barang_id'");
} if (isset($_POST['hapus'])) {
    $barang_id = $_POST['id_barang'];
    $data->exec("UPDATE chekout SET status = 'Ditolak' WHERE id_chekout = '$barang_id'");
}
    
?>

<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4"><i class="fa-solid fa-shop"></i> Belum Dibayar</h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=admin-home">Beranda</a> | Belum Dibayar</li>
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
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>Gambar</th>
                            <th>Jumlah</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Pemesan</th>
                            <th>Dibayar</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php $no = 0 ?>
                      <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><img src="img/<?= $row['gambar'] ?>" width="100"><img src="img/<?= $row['gambar2'] ?>" width="100"></td>
                            <td><?= $row['jumlah'] ?></td>
                            <?php if ($row['kategori'] == 'Pria' || $row['kategori'] == 'Wanita' || $row['kategori'] == 'Anak') { ?> 
                            <td>Pakaian <?= $row['kategori'] ?></td>
                            <?php } else { ?>
                            <td><?= $row['kategori'] ?></td>
                            <?php } ?>
                            <?php $row['harga'] = number_format($row['harga'], 0, ',', '.') ?>
                            <td>Rp <?= $row['harga'] ?></td>
                            <td><?= $row['nama_pengguna'] ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="id_barang" value="<?= $row['id_chekout'] ?>">
                                    <button class="btn btn-primary" name="setuju" style="margin-bottom: 5px" onclick="return confirm('Konfirmasi pembayaran?')"><i class="fa-solid fa-check"></i></button><br>
                                </form>
                            </td>
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                </div>
            </div>
        </div>
</main>