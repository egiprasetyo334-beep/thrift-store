<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM user ORDER BY role ASC");
$row = $cek->fetchArray();

if (isset($_POST['hapus_akun'])) {
    $id_user = $_POST['id_user'];
    $data->exec("PRAGMA foreign_keys = OFF");
    $data->exec("DELETE FROM user WHERE id_user = '$id_user'");
    
    echo "<script>alert('Penghapusan akun selesai')</script>";
}
?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><i class="fa-solid fa-circle-user"></i> Kelola Akun</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="?page=admin-home">Beranda</a> | Akun Terdaftar</li>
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
                            <th>#</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = $cek->fetchArray()) { ?>
                        <tr>
                          <td><?= ++$no ?></td>
                          <td><?= $row['nama_pengguna'] ?></td>
                          <td><?= $row['username'] ?></td>
                          <td><?= $row['role'] ?></td>
                          <td><?= $row['alamat'] ?></td>
                          <?php $format = substr($row['no'], 0, 3) . '-' . substr($row['no'], 3, 4) . '-' . substr($row['no'], 7); ?>
                          <td>+62 <?= $format ?></td>
                          <?php if ($row['role'] == 'Admin') { ?>
                          <td><i class="fa-solid fa-user-gear"></i></td>
                          <?php } ?>
                          <?php if ($row['role'] == 'User' || $row['role'] == 'Penjual') { ?>
                          <td>
                              <form method="post">
                                  <input type="hidden" name="id_user" value="<?= $row['id_user'] ?>">
                                  <button class="btn btn-primary" name="hapus_akun" onclick="return confirm('Anda yakin ingin menghapus akun ini?')"><i class="fa-solid fa-trash-can"></i></button>
                              </form>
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