<?php
include 'koneksi.php';

$cek = $data->query("SELECT * FROM buku");
$row = $cek->fetchArray();
$cek4 = $data->query("SELECT buku.*, user.*, favorit.* FROM favorit
  JOIN buku ON favorit.buku_id = buku.id_buku
  JOIN user ON favorit.user_id = user.id_user
  WHERE id_user = '$_SESSION[id_user]'
");
$row4 = $cek4->fetchArray();
$cek2 = $data->query("SELECT * FROM favorit WHERE id_favorit = '$row4[buku_id]' AND user_id = '$_SESSION[id_user]'");
$row2 = $cek2->fetchArray();
if ($row2) {
  $tanda = '<i class="fa-solid fa-bookmark"></i>';
} else {
  $tanda = '<i class="fa-regular fa-bookmark"></i>';
}

if (isset($_POST['pinjam'])) {
  $buku = $_POST['id_buku'];
  $user = $_SESSION['id_user'];
  $tanggal_pinjam = date('d-m-Y');
  $deadline = 3;
  $status = 'Menunggu Persetujuan';
  $data->exec("INSERT INTO pinjam (id_user, id_buku, tanggal_pinjam, deadline, status) VALUES
    ('$user', '$buku', '$tanggal_pinjam', '$deadline', '$status')
  ");
  $data->exec("UPDATE buku SET stok_buku = stok_buku - 1 WHERE id_buku = '$buku'");
  echo "<script>alert('Buku berhasil dipinjam, dan sedang menunggu persetujuan!')</script>";
} else if (isset($_POST['bookmark'])) {
  $cek3 = $data->query("SELECT * FROM favorit WHERE user_id = '$_SESSION[id_user]' AND buku_id = '$_POST[id_buku]'");
  $row = $cek3->fetchArray();
  if ($row) {
    $tanda = '<i class="fa-regular fa-bookmark"></i>';
    echo "<script>alert('Buku sudah ada di favorit!')</script>";
  } else {
    $tanda = '<i class="fa-regular fa-bookmark"></i>';
    $buku = $_POST['id_buku'];
    $user = $_SESSION['id_user'];
    $data->exec("INSERT INTO favorit (id_user, id_buku) VALUES
      ('$user', '$buku')
    ");
    echo "<script>alert('Buku berhasil ditambahkan ke favorit!')</script>";
  }
}
if ($row) {
  $tanda = '<i class="fa-solid fa-bookmark"></i>';
} else if (!$row) {
  $tanda = '<i class="fa-regular fa-bookmark"></i>';
}
$no = 0;

if ($_SESSION['bahasa'] == 'English') {
?>

<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4">Books List</h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active"><a href="index.php?page=home" style="text-decoration:none">Home</a> | Borrow Books</li>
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
                            <th>Cover</th>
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
                          <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                          <td><?= $row['nama_buku'] ?></td>
                          <td><?= $row['kategori_buku'] ?></td>
                          <td><?= $row['stok_buku'] ?></td>
                          <td><?= $row['nama_penulis'] ?></td>
                          <td><?= $row['tahun_terbit'] ?></td>
                          <td>
                            <form method="post">
                              <input type="hidden" name="id_buku" value="<?= $row['id_buku'] ?>">
                              <button style="padding:2px" type="submit" name="pinjam" class="btn btn-primary"><i class="fa-solid fa-plus"></i></button>
                              <!-- <?php if ($row4['buku_id'] && $row['id_buku'] == true) { ?> -->
                              <button style="padding:3px" type="submit" name="bookmark" class="btn btn-primary">$tanda</button>
                              <!-- <?php } else { ?> -->
                              <button style="padding:3px" type="submit" name="bookmark" class="btn btn-primary"><i class="fa-regular fa-bookmark"></i></button>
                              <!-- <?php } ?> -->
                              <a style="padding:2px" class="btn btn-primary" href="?page=detail_buku&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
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
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
  <div class="container-fluid px-4">
  <h1 class="mt-4">Daftar Buku</h1>
  <ol class="breadcrumb mb-4">
      <li class="breadcrumb-item active"><a href="index.php?page=home" style="text-decoration:none">halaman Utama</a> | Daftar Buku</li>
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
                            <th>Sampul</th>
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
                          <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                          <td><?= $row['nama_buku'] ?></td>
                          <td><?= $row['kategori_buku'] ?></td>
                          <td><?= $row['stok_buku'] ?></td>
                          <td><?= $row['nama_penulis'] ?></td>
                          <td><?= $row['tahun_terbit'] ?></td>
                          <td>
                            <form method="post">
                              <input type="hidden" name="id_buku" value="<?= $row['id_buku'] ?>">
                              <button style="padding:2px" type="submit" name="pinjam" class="btn btn-primary"><i class="fa-solid fa-plus"></i></button>
                              <button style="padding:3px" type="submit" name="bookmark" class="btn btn-primary"><?= $tanda ?></button>
                              <a style="padding:2px" class="btn btn-primary" href="?page=detail_buku&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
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
<?php } ?>