<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM user");
$cek2 = $data->query("SELECT * FROM user WHERE role = 'User'");
$no = 0;

if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-user-group"></i> List of Borrowers</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php">Home</a> / List of Borrowers</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-user"></i>
                Daftar Peminjam
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek2->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_pengguna'] ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['role'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if  ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-user-group"></i> Daftar Peminjam</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php">Beranda</a> | Daftar Peminjam</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-user"></i>
                Daftar Peminjam
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $cek2->fetchArray()) { ?>
                        <tr>
                            <td><?= ++$no ?></td>
                            <td><?= $row['nama_pengguna'] ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['role'] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php } ?>