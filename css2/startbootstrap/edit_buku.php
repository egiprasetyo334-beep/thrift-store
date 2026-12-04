<?php
include 'koneksi.php';

$id = $_GET['id'];
$cek = $data->query("SELECT * FROM buku WHERE id_buku = '$id'");
$row = $cek->fetchArray();
if (isset($_POST['edit'])) {
    $nama_buku = $_POST['nama_buku'];
    $kategori_buku = $_POST['kategori_buku'];
    $stok_buku = $_POST['stok_buku'];
    $nama_penulis = $_POST['nama_penulis'];
    $deskripsi_buku = $_POST['deskripsi_buku'];
    $sinopsis = $_POST['sinopsis'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "assets/img/" . $gambar;
    $gambar2 = $_FILES['gambar2']['name'];
    $tmp2 = $_FILES['gambar2']['tmp_name'];
    $path2 = "assets/img/" . $gambar2;
    move_uploaded_file($tmp, $path);
    move_uploaded_file($tmp2, $path2);
    
    $tmt = $data->prepare("UPDATE buku SET gambar_buku = ? WHERE id_buku = ?");
    $tmt2 = $data->prepare("UPDATE buku SET gambar2 = ? WHERE id_buku = ?");
  
    $data->exec("UPDATE buku SET nama_buku = '$nama_buku', kategori_buku = '$kategori_buku', stok_buku = '$stok_buku', nama_penulis = '$nama_penulis', deskripsi_buku = '$deskripsi_buku', tahun_terbit = '$tahun_terbit', gambar_buku = '$gambar', gambar2 = '$gambar2', sinopsis = '$sinopsis' WHERE id_buku = '$id'");
    move_uploaded_file($_FILES['gambar']['name'], 'assets/img/' . $gambar);
    move_uploaded_file($_FILES['gambar2']['name'], 'assets/img/' . $gambar2);
    echo "<script>alert('Buku berhasil diubah!'); location='index.php?page=kelola_buku'</script>";
}

    if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Edit Books</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaBuku" type="text" name="nama_buku" value="<?= $row['nama_buku'] ?>" />
                                <label for="inputNamaBuku">Book Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputKategoriBuku" type="text" name="kategori_buku" value="<?= $row['kategori_buku'] ?>" />
                                <label for="inputKategoriBuku">Genre</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputStokBuku" type="text" name="stok_buku" value="<?= $row['stok_buku'] ?>" />
                                <label for="inputStokBuku">Stock</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaPenulis" type="text" name="nama_penulis" value="<?= $row['nama_penulis'] ?>" />
                                <label for="inputNamaPenulis">Author</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputDeskripsiBuku" type="text" name="deskripsi_buku" />
                                <?= $row['deskripsi_buku'] ?></textarea>
                                <label for="inputDeskripsiBuku">Description</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputSinopsisBuku" type="text" name="sinopsis" />
                                <?= $row['sinopsis'] ?></textarea>
                                <label for="inputSinopsisBuku">Synopsis</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputTahunTerbit" type="text" name="tahun_terbit" value="<?= $row['tahun_terbit'] ?>" />
                                <label for="inputTahunTerbit">Publication Year</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar" value="<?= $row['gambar_buku'] ?>" class="form-control" id="inputGambar" value="<?= $row['gambar_buku'] ?>" />
                                <label for="inputGambar">Cover</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar2" value="<?= $row['gambar2'] ?>" class="form-control" id="inputGambar2" />
                                <label for="inputGambar">Detailed Image</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="edit">Edit Buku</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>

<?php if ($_SESSION['bahasa'] == 'Indonesia') { ?>
<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Edit Buku</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaBuku" type="text" name="nama_buku" value="<?= $row['nama_buku'] ?>" />
                                <label for="inputNamaBuku">Nama Buku</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputKategoriBuku" type="text" name="kategori_buku" value="<?= $row['kategori_buku'] ?>" />
                                <label for="inputKategoriBuku">Genre</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputStokBuku" type="text" name="stok_buku" value="<?= $row['stok_buku'] ?>" />
                                <label for="inputStokBuku">Stok Buku</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaPenulis" type="text" name="nama_penulis" value="<?= $row['nama_penulis'] ?>" />
                                <label for="inputNamaPenulis">Nama Penulis</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputDeskripsiBuku" type="text" name="deskripsi_buku" />
                                <?= $row['deskripsi_buku'] ?></textarea>
                                <label for="inputDeskripsiBuku">Deskripsi Buku</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputSinopsisBuku" type="text" name="sinopsis" />
                                <?= $row['sinopsis'] ?></textarea>
                                <label for="inputSinopsisBuku">Sinopsis Buku</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputTahunTerbit" type="text" name="tahun_terbit" value="<?= $row['tahun_terbit'] ?>" />
                                <label for="inputTahunTerbit">Tahun Terbit</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar" value="<?= $row['gambar_buku'] ?>" class="form-control" id="inputGambar" value="<?= $row['gambar_buku'] ?>" />
                                <label for="inputGambar">Gambar Sampul</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar2" value="<?= $row['gambar2'] ?>" class="form-control" id="inputGambar2" />
                                <label for="inputGambar">Gambar Detail</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="edit">Edit Buku</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>