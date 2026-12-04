<?php
include 'koneksi.php';

$cek =  $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
    JOIN buku ON pinjam.id_buku = buku.id_buku
    JOIN user ON pinjam.id_user = user.id_user
    WHERE pinjam.status = 'Dipinjam'
");
$cek2 =  $data->query("SELECT pinjam.*, buku.*, user.* FROM pinjam
    JOIN buku ON pinjam.id_buku = buku.id_buku
    JOIN user ON pinjam.id_user = user.id_user
    WHERE pinjam.status = 'Dipinjam' AND pinjam.id_user = '$_SESSION[id_user]'
");
$no = 0;

if (isset($_POST['return'])) {
    $data->exec("UPDATE pinjam SET status = 'Dikembalikan' WHERE status = 'Dipinjam' AND id_user = '$_SESSION[id_user]'");
    $data->exec("UPDATE buku SET stok_buku = stok_buku + 1 WHERE id_buku IN (SELECT id_buku FROM pinjam WHERE status = 'Dikembalikan' AND id_user = '$_SESSION[id_user]')");
    echo  "<script>alert('Semua buku berhasil dikembalikan!')</script>";
}
$tanggal_pinjam = date('d-m-Y');
$row = $cek2->fetchArray();
// if ($row['deadline'] < 1 && $row['status'] == 'Dipinjam') {
//     $data->exec("UPDATE pinjam SET status = 'Dikembalikan' WHERE deadline < 1 AND status = 'Dipinjam'");
//     $data->exec("UPDATE buku SET stok_buku = stok_buku + 1 WHERE id_buku IN (SELECT id_buku FROM pinjam WHERE deadline < date('now') AND status = 'Dikembalikan')");
// }

if ($_SESSION['role'] == 'Admin') {
    if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Loan List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a href="?page=daftar_pinjaman" style="text-decoration:none">Not yet Confirmed</a> / It's been Confirmed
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
                            <th>Title</th>
                            <th>Name</th>
                            <th>Borrow Date</th>
                            <th>Deadline</th>
                            <th>Status</th>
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
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a class="nav-link" href="?page=daftar_pinjaman">
                    <div style="color:blue" class="sb-nav-link-icon"><i class="fa-solid fa-circle-exclamation"></i> Not yet Confirmed</div>
                </a>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Daftar Pinjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a href="?page=daftar_pinjaman" style="text-decoration:none">Belum Dikonfirmasi</a> | Sudah Dikonfirmasi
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
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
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
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a class="nav-link" href="?page=daftar_pinjaman">
                    <div style="color:blue" class="sb-nav-link-icon"><i class="fa-solid fa-circle-exclamation"></i> Not yet Confirmed</div>
                </a>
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
        <h1 class="mt-4">Loans List</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a href="?page=daftar_pinjaman" style="text-decoration:none">Not yet Confirmed</a> | It's been Confirmed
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
                            <th>Borrow Date</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Return</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek2->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['deadline'] ?> Hari</td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <a class="nav-link" href="?page=kembalikan_buku&id=<?= $row['id_pinjam'] ?>" onclick="return confirm('Anda yakin ingin mengembalikan buku ini?')">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i></div>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a style="text-decoration:none" href="?page=daftar_pinjaman">
                    <div class="btn btn-primary"><i class="fa-solid fa-circle-exclamation"></i> Not yet Confirmed</div>
                </a>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Daftar Pinjaman</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">
                <a href="?page=daftar_pinjaman" style="text-decoration:none">Belum Dikonfirmasi</a> | Sudah Dikonfirmasi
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
                            <th>Tanggal Pinjam</th>
                            <th>Tenggat Waktu</th>
                            <th>Status</th>
                            <th>Kembalikan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek2->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_buku'] ?></td>
                            <td><?= $row['tanggal_pinjam'] ?></td>
                            <td><?= $row['deadline'] ?> Hari</td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <a class="nav-link" href="?page=kembalikan_buku&id=<?= $row['id_pinjam'] ?>" onclick="return confirm('Anda yakin ingin mengembalikan buku ini?')">
                                    <div class="sb-nav-link-icon"><i class="fa-solid fa-square-check"></i></div>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <!-- <form method="post">
                    <button title="Kembalikan Semua Buku" class="btn btn-primary" name="return" onclick="return confirm('Apakah Anda yakin ingin mengembalikan semua buku?')"><i class="fa-solid fa-rotate-left"></i> Kembalikan Semua</button>
                </form> -->
                <a style="text-decoration:none" href="?page=daftar_pinjaman">
                    <div class="btn btn-primary"><i class="fa-solid fa-circle-exclamation"></i> Belum Dikonfirmasi</div>
                </a>
            </div>
        </div>
    </div>
</main>
<?php } ?>
<?php } ?>