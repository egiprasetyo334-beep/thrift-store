<?php
include 'koneksi.php';

$cek = $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
  JOIN buku ON pinjam.id_buku = buku.id_buku
   JOIN user ON pinjam.id_user = user.id_user
   WHERE pinjam.status = 'Dikembalikan' AND pinjam.id_user = '$_SESSION[id_user]'
   ORDER BY pinjam.id_pinjam DESC
");
$cek2 = $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
  JOIN buku ON pinjam.id_buku = buku.id_buku
   JOIN user ON pinjam.id_user = user.id_user
   WHERE pinjam.status = 'Dikembalikan'
   ORDER BY pinjam.id_pinjam DESC
");

if ($_SESSION['role'] == 'Admin') {
    if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-clock-rotate-left"></i> History</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a style="text-decoration:none" href="index.php?page=home">Home</a> | It's been Returned
            </li>
        </ol>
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
                            <th>Borrowers Name</th>
                            <th>Borrow Date</th>
                            <th>Return Borrow</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek2->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                            <td><?= $row['nama_pengguna'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['tanggal_kembali'] ?></td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php } ?>
        
<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-clock-rotate-left"></i> Histori Pinjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a style="text-decoration:none" href="index.php?page=sudah_dikonfirmasi">Daftar Pinjaman</a> | Sudah Dikembalikan
            </li>
        </ol>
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
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['tanggal_kembali'] ?></td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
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
        <h1 class="mt-4"><i class="fa-solid fa-clock-rotate-left"></i> History</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a style="text-decoration:none" href="index.php?page=sudah_dikonfirmasi">Loan List</a> | It's been Returned
            </li>
        </ol>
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
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['tanggal_kembali'] ?></td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php } ?>
        
<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-clock-rotate-left"></i> Histori Pinjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a style="text-decoration:none" href="index.php?page=sudah_dikonfirmasi">Daftar Pinjaman</a> | Sudah Dikembalikan
            </li>
        </ol>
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
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['tanggal_kembali'] ?></td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php } ?>
<?php } ?>