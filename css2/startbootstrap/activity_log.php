<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM user WHERE id_user = '$_SESSION[id_user]'");

$hasil2 = "";

?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Activity Log</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Activity Log</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-book"></i>
                Activity Log
            </div>
            <div class="card-body">
              <h3><?= $_SESSION['nama_pengguna'] ?></h3> telah login pada :
              <br>
                <?php while ($row = $cek->fetchArray()) { ?>
                  <?= $row['waktu_login'] ?>
                <?php } ?>
              <!-- <?= $row['waktu_login'] ?> -->
              <br>
              pukul :
              <br>
              <?php
              if (date("H : i", time() + 60 * 60 * 7) > "12 : 00") {
                  $hasil2 = "PM";
              } else if (date("H : i", time() + 60 * 60 * 7) < "12 : 00") {
                  $hasil2 = "AM";
              } ?>
              <?= date("H:i", time() + 60 * 60 * 7) ?> <?= $hasil2 ?>
              <br>
              <!-- <?= $_SESSION['waktu_login'] ?> pukul <?= date("H : i", time() + 60 * 60 *7) ?> -->
            </div>
        </div>
    </div>
</main>