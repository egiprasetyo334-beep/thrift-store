<?php
include  'koneksi.php';

// if (isset($_POST['pinjam'])) {
//     $id_buku = $_POST['id_buku'];
//     $id_user = $_SESSION['id_user'];
//     $tanggal_pinjam = date('Y-m-d');
//     $deadline = date('Y-m-d', strtotime($tanggal_pinjam . ' + 7 days'));

//     $cek_pinjam = $data->query("SELECT * FROM pinjam WHERE id_user = '$id_user' AND id_buku = '$id_buku' AND status = 'Menunggu Persetujuan'");
//     $row_pinjam = $cek_pinjam->fetchArray();
//     $cek_pinjam2 = $data->query("SELECT * FROM pinjam WHERE id_user = '$id_user' AND id_buku = '$id_buku' AND status = 'Dipinjam'");
//     $row_pinjam2 = $cek_pinjam2->fetchArray();
//     if ($row_pinjam) {
//         echo "<script>alert('Buku sedang menunggu persetujuan!')</script>";
//     } else if ($row_pinjam2) {
//         echo "<script>alert('Buku sedang dipinjam!')</script>";
//     } else {
//         $data->exec("INSERT INTO pinjam (id_user, id_buku, tanggal_pinjam, deadline, status) VALUES
//             ('$id_user', '$id_buku', '$tanggal_pinjam', '$deadline', 'Menunggu Persetujuan')
//         ");
//         $data->exec("UPDATE buku SET stok_buku = stok_buku - 1 WHERE id_buku = '$id_buku'");
//         echo "<script>alert('Buku berhasil dipinjam, dan sedang menunggu persetujuan!')</script>";
//     }
// }

$cek = $data->query("SELECT buku.*, user.*, favorit.* FROM favorit
JOIN buku ON favorit.buku_id = buku.id_buku
JOIN user ON favorit.user_id = user.id_user
WHERE favorit.user_id = '$_SESSION[id_user]'");

$no = 0;

if ($_SESSION['bahasa'] == 'English') {
?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Favorite Books</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php?page=home">Home</a> / Favorite Books</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-book"></i>
                List of Favorite Books
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Cover</th>
                            <th>Genre</th>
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
                                <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                                <td><?= $row['kategori_buku'] ?></td>
                                <td><?= $row['nama_penulis'] ?></td>
                                <td><?= $row['tahun_terbit'] ?></td>
                                <td>
                                    <form method="post">
                                        <a href="?page=detail_buku2&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
                                        <a href="hapus_favorit.php?id=<?= $row['id_favorit'] ?>" onclick="return confirm('Anda yakin ingin menghapus buku ini dari favorit?')"><i class="fa-solid fa-trash"></i></a>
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
        <h1 class="mt-4">Buku Favorit</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a style="text-decoration:none" href="index.php?page=home">Beranda</a> | Buku Favorit</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fa-solid fa-book"></i>
                Daftar Buku Favorit
            </div>
            <div class="card-body">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Sampul</th>
                            <th>Genre</th>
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
                                <td><img src="assets/img/<?= $row['gambar_buku'] ?>" width="100"></td>
                                <td><?= $row['kategori_buku'] ?></td>
                                <td><?= $row['nama_penulis'] ?></td>
                                <td><?= $row['tahun_terbit'] ?></td>
                                <td>
                                    <form method="post">
                                        <a href="?page=detail_buku2&id=<?= $row['id_buku'] ?>"><i class="fa-solid fa-circle-info"></i></a>
                                        <a href="hapus_favorit.php?id=<?= $row['id_favorit'] ?>" onclick="return confirm('Anda yakin ingin menghapus buku ini dari favorit?')"><i class="fa-solid fa-trash"></i></a>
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