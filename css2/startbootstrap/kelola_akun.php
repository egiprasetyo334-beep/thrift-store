<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM user ORDER BY role ASC");
$row = $cek->fetchArray();
if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-circle-user"></i> Manage Account</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Registered Account</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-user"></i>
                Account List
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Address</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                          <td><?= $row['id_user'] ?></td>
                          <td><?= $row['nama_pengguna'] ?></td>
                          <td><?= $row['username'] ?></td>
                          <td><?= $row['password'] ?></td>
                          <td><?= $row['role'] ?></td>
                          <td><?= $row['alamat'] ?></td>
                            <?php if ($row['role'] == 'Admin') { ?>
                              <td><i class="fa-solid fa-user-gear"></i></td>
                            <?php } ?>
                            <?php if ($row['role'] == 'User') { ?>
                          <td>
                            <a href="hapus_akun.php?id=<?= $row['id_user'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini?')"><i class="fa-solid fa-trash-can"></i></a>
                          </td>
                            <?php } ?>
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
        <h1 class="mt-4"><i class="fa-solid fa-circle-user"></i> Kelola Akun</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=home">Halaman Utama</a> | Akun Terdaftar</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-user"></i>
                Akun Terdaftar
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Alamat</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                          <td><?= ++$no ?></td>
                          <td><?= $row['nama_pengguna'] ?></td>
                          <td><?= $row['username'] ?></td>
                          <td><?= $row['password'] ?></td>
                          <td><?= $row['role'] ?></td>
                          <td><?= $row['alamat'] ?></td>
                            <?php if ($row['role'] == 'Admin') { ?>
                              <td><i class="fa-solid fa-user-gear"></i></td>
                            <?php } ?>
                            <?php if ($row['role'] == 'User') { ?>
                          <td>
                            <a href="hapus_akun.php?id=<?= $row['id_user'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini?')"><i class="fa-solid fa-trash-can"></i></a>
                          </td>
                            <?php } ?>
                        </tr>
                      <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php } ?>