<?php
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama_buku = $_POST['nama_buku'];
    $kategori_buku = $_POST['kategori_buku'];
    $stok_buku = $_POST['stok_buku'];
    $nama_penulis = $_POST['nama_penulis'];
    $deskripsi_buku = $_POST['deskripsi_buku'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $gambar_buku = $_FILES['gambar_buku']['name'];
    $gambar2 = $_FILES['gambar2']['name'];
    $sinopsis_buku = $_POST['sinopsis_buku'];

    $cek = $data->query("SELECT * FROM buku WHERE nama_buku = '$nama_buku'");
    $row = $cek->fetchArray();
    if ($row) {
        echo "<script>alert('Buku sudah ada!')</script>";
    } else {
        $tmp = $_FILES['gambar_buku']['tmp_name'];
        $path = "assets/img/" . $gambar_buku;
        $tmp2 = $_FILES['gambar2']['tmp_name'];
        $path2 = "assets/img/" . $gambar2;
        move_uploaded_file($tmp, $path);
        move_uploaded_file($tmp2, $path2);

        $data->exec("INSERT INTO buku (nama_buku, gambar_buku, gambar2, kategori_buku, stok_buku, nama_penulis, deskripsi_buku, tahun_terbit, sinopsis) VALUES
            ('$nama_buku', '$gambar_buku', '$gambar2', '$kategori_buku', '$stok_buku', '$nama_penulis', '$deskripsi_buku', '$tahun_terbit', '$sinopsis_buku')
        ");
        echo "<script>alert('Buku berhasil ditambahkan!'); location='index.php?page=kelola_buku'</script>";
    }
}

    if ($_SESSION['bahasa'] == 'English') {
?>

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Add Book</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaBuku" type="text" name="nama_buku" />
                                <label for="inputNamaBuku">Title</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputKategoriBuku" type="text" name="kategori_buku" />
                                <label for="inputKategoriBuku">Genre</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputStokBuku" type="number" name="stok_buku" />
                                <label for="inputStokBuku">Stock</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaPenulis" type="text" name="nama_penulis" />
                                <label for="inputNamaPenulis">Author</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputDeskripsiBuku" type="text" name="deskripsi_buku" />
                                </textarea>
                                <label for="inputDeskripsiBuku">Description</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputSinopsisBuku" type="text" name="sinopsis_buku" />
                                </textarea>
                                <label for="inputSinopsisBuku">Synopsis</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputTahunTerbit" type="number" name="tahun_terbit" />
                                <label for="inputTahunTerbit">Publication Year</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar_buku" class="form-control" id="inputGambar" />
                                <label for="inputGambar">Cover</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar2" class="form-control" id="inputGambar" />
                                <label for="inputGambar">Detail</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="tambah">Add Book</button></div>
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
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Tambah Buku</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaBuku" type="text" name="nama_buku" />
                                <label for="inputNamaBuku">Judul</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputKategoriBuku" type="text" name="kategori_buku" />
                                <label for="inputKategoriBuku">Genre</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputStokBuku" type="number" name="stok_buku" />
                                <label for="inputStokBuku">Stok</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaPenulis" type="text" name="nama_penulis" />
                                <label for="inputNamaPenulis">Pengarang</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputDeskripsiBuku" type="text" name="deskripsi_buku" />
                                </textarea>
                                <label for="inputDeskripsiBuku">Deskripsi</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputSinopsisBuku" type="text" name="sinopsis_buku" />
                                </textarea>
                                <label for="inputSinopsisBuku">Sinopsis</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputTahunTerbit" type="number" name="tahun_terbit" />
                                <label for="inputTahunTerbit">Tahun Terbit</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar_buku" class="form-control" id="inputGambar" />
                                <label for="inputGambar">Sampul</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar2" class="form-control" id="inputGambar" />
                                <label for="inputGambar">Detail</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="tambah">Tambah Buku</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php } ?>