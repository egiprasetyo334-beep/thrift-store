<?php
include 'koneksi.php';
$id_user = $_SESSION['id_user'];

$cek = $data->query("SELECT * FROM chekout
    JOIN user ON chekout.user_chekout_id = user.id_user
    JOIN barang ON chekout.barang_id = barang.id_barang
    WHERE status = 'Sudah Bayar' AND barang.user_id = '$id_user'
");
?>

<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4"><i class="fa-solid fa-shop"></i> Sudah Dibayar</h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=admin-home">Beranda</a> | Sudah Dibayar</li>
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
                            <!-- <th>Info</th> -->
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
                            <!-- <td>
                                <form method="post">
                                    <a class="btn btn-primary" href="admin.php?page=admin-detail-2&id=<?= $row['barang_id'] ?>" style="margin-bottom: 5px"><i class="fa-solid fa-circle-info"></i></a><br>
                                    <input type="hidden" name="id_barang" value="<?= $row['id_barang'] ?>">
                                    <button class="btn btn-primary" name="setuju" onclick="return confirm('Setujui?')" style="margin-bottom: 5px"><i class="fa-solid fa-check"></i></button><br>
                                    <button class="btn btn-primary" name="hapus" onclick="return confirm('Yakin menolak pesanan?')"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                            </td> -->
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                </div>
            </div>
        </div>
</main>