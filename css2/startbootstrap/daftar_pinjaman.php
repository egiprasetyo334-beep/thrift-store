<?php
include 'koneksi.php';

$cek2 =  $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
  JOIN buku ON pinjam.id_buku = buku.id_buku
  JOIN user ON pinjam.id_user = user.id_user
  WHERE pinjam.status = 'Dipinjam'
");

$cek =  $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
  JOIN buku ON pinjam.id_buku = buku.id_buku
  JOIN user ON pinjam.id_user = user.id_user
  WHERE pinjam.status = 'Menunggu Persetujuan'
  ORDER BY pinjam.id_pinjam DESC
");

$cek3 =  $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
  JOIN buku ON pinjam.id_buku = buku.id_buku
  JOIN user ON pinjam.id_user = user.id_user
  WHERE pinjam.status = 'Menunggu Persetujuan' AND pinjam.id_user = '$_SESSION[id_user]'
");

$cek4 =  $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
  JOIN buku ON pinjam.id_buku = buku.id_buku
  JOIN user ON pinjam.id_user = user.id_user
  WHERE pinjam.status = 'Dipinjam' AND pinjam.id_user = '$_SESSION[id_user]'
");

if (isset($_POST['konfirmasi'])) {
    $data->exec("UPDATE pinjam SET status = 'Dipinjam' WHERE status = 'Menunggu Persetujuan'");
    echo  "<script>alert('Semua buku berhasil dikonfirmasi!'); location='index.php?page=sudah_dikonfirmasi'</script>";
}

$no = 0;
if ($_SESSION['role'] == 'Admin') {
    if ($_SESSION['bahasa'] == 'English') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-arrow-right-arrow-left"></i> Loans List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=home">Home</a> / Not yet confirmed</li>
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
                            <th>Name</th>
                            <th>Borrow Date</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Confirm</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['nama_pengguna'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['deadline'] ?> Hari</td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <a href="konfirmasi.php?id=<?= $row['id_pinjam'] ?>"><i style="margin-left:40%" class="fa-solid fa-square-check"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a class="nav-link" href="?page=sudah_dikonfirmasi">
                    <div style="color:blue" class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i> It's been confirmed</div>
                </a>
                <br>
                <form method="post">
                    <button class="btn btn-primary" name="konfirmasi"><i class="fa-solid fa-square-check"></i> Confirm All</button>
                </form>
            </div>
        </div>
</main>
<?php } ?>
        
<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-arrow-right-arrow-left"></i> Loans List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=home">Halaman Utama</a> | Belum dikonfirmasi</li>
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
                            <th>Nama</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
                            <th>Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['nama_pengguna'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['deadline'] ?> Hari</td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <a href="konfirmasi.php?id=<?= $row['id_pinjam'] ?>"><i style="margin-left:40%" class="fa-solid fa-square-check"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a class="nav-link" href="?page=sudah_dikonfirmasi">
                    <div style="color:blue" class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i> Sudah dikonfirmasi</div>
                </a>
                <br>
                <form method="post">
                    <button class="btn btn-primary" name="konfirmasi"><i class="fa-solid fa-square-check"></i> Konfirmasi Semua</button>
                </form>
            </div>
        </div>
</main>
<?php } ?>
<?php } ?>

<?php if ($_SESSION['role'] == 'User') {
    if ($_SESSION['bahasa'] == 'English') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-arrow-right-arrow-left"></i> Loans List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=home">Home</a> / List of Unconfirmed Loans</li>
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
                            <th>Borrow Date</th>
                            <th>Deadline</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek3->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['deadline'] ?> Hari</td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a style="text-decoration:none" href="?page=sudah_dikonfirmasi">
                    <div class="btn btn-primary"><i class="fa-solid fa-square-check"></i> It's been Confirmed</div>
                </a>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-arrow-right-arrow-left"></i> Daftar Pinjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=home">Beranda</a> | Belum Dikonfirmasi</li>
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
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek3->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['deadline'] ?> Hari</td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a style="text-decoration:none" href="?page=sudah_dikonfirmasi">
                    <div class="btn btn-primary"><i class="fa-solid fa-square-check"></i> Sudah Dikonfirmasi</div>
                </a>
            </div>
        </div>
    </div>
</main>
<?php } ?>
<?php } ?>