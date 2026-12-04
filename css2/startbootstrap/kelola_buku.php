<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM buku");
$row = $cek->fetchArray();

if ($_SESSION['bahasa'] == 'English') {
?>
<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4"><i class="fa-solid fa-book"></i> Manage Books</h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active">Books List</li>
  </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-book"></i>
                Books Table
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Genre</th>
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
                            <td><?= $row['kategori_buku'] ?></td>
                            <td><?= $row['stok_buku'] ?></td>
                            <td><?= $row['nama_penulis'] ?></td>
                            <td><?= $row['tahun_terbit'] ?></td>
                            <td>
                                <a href="index.php?page=detail_buku&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
                                <a href="index.php?page=edit_buku&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="hapus_buku.php?id=<?= $row['id_buku'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')"><i class="fa-solid fa-trash-can"></i></a>
                            </td>
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                    <a class="nav-link" href="index.php?page=tambah_buku">
                        <div style="color:blue" class="sb-nav-link-icon"><i class="fa-solid fa-plus"></i> Add Book</div>
                    <a class="nav-link" href="hapus_semua.php" onclick="return confirm('Apakah Anda yakin ingin menghapus semua buku?')">
                        <div style="color:red" class="sb-nav-link-icon"><i class="fa-solid fa-trash-can"></i> Delete All Book</div>
                    </a>
                </div>
            </div>
        </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4"><i class="fa-solid fa-book"></i> Kelola Buku</h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=home">Beranda</a> | Daftar Buku</li>
  </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-book"></i>
                Tabel Buku
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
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
                            <td><?= $row['kategori_buku'] ?></td>
                            <td><?= $row['stok_buku'] ?></td>
                            <td><?= $row['nama_penulis'] ?></td>
                            <td><?= $row['tahun_terbit'] ?></td>
                            <td>
                                <a href="index.php?page=detail_buku&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
                                <a href="index.php?page=edit_buku&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="hapus_buku.php?id=<?= $row['id_buku'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')"><i class="fa-solid fa-trash-can"></i></a>
                            </td>
                        </tr>
                      <?php } ?>
                      </tbody>
                    </table>
                    <a class="nav-link" href="index.php?page=tambah_buku">
                        <div style="color:blue" class="sb-nav-link-icon"><i class="fa-solid fa-plus"></i> Tambah Buku</div>
                    <a class="nav-link" href="hapus_semua.php" onclick="return confirm('Apakah Anda yakin ingin menghapus semua buku?')">
                        <div style="color:red" class="sb-nav-link-icon"><i class="fa-solid fa-trash-can"></i> Hapus Semua Buku</div>
                    </a>
                </div>
            </div>
        </div>
</main>
<?php } ?>