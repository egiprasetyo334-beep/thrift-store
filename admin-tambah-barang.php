<?php
include 'koneksi.php';
$id_user = $_SESSION['id_user'];

if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $deskripsi_panjang = $_POST['deskripsi_panjang'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $gambar = $_FILES['gambar']['name'];
    $gambar2 = $_FILES['gambar2']['name'];
    $data->exec("PRAGMA foreign_keys = OFF");

    $cek = $data->query("SELECT * FROM barang WHERE nama = '$nama' AND user_id = '$id_user'");
    $row = $cek->fetchArray();
    if ($_POST['stok'] <= 0) {
		echo "<script>alert('Stok tidak bisa kosong!')</script>";
	} else if ($row) {
        echo "<script>alert('Barang sudah ada!')</script>";
    } else {
        $tmp = $_FILES['gambar']['tmp_name'];
        $path = "img/" . $gambar;
        $tmp2 = $_FILES['gambar2']['tmp_name'];
        $path2 = "img/" . $gambar2;
        move_uploaded_file($tmp, $path);
        move_uploaded_file($tmp2, $path2);

        $data->exec("INSERT INTO barang (nama, stok, deskripsi, deskripsi_panjang, harga, kategori, gambar, gambar2, nilai, user_id) VALUES
            ('$nama', '$stok', '$deskripsi', '$deskripsi_panjang', '$harga', '$kategori', '$gambar', '$gambar2', '4.5', '$id_user')
        ");
        echo "<script>alert('Barang berhasil ditambahkan!'); location='?page=admin-kelola-toko'</script>";
    }
} else {
    $data->exec("PRAGMA foreign_keys = ON");
}

?>

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Tambah Barang</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3 mb-md-0">
                                <input class="form-control" id="inputNamaBuku" type="text" name="nama" />
                                <label for="inputNamaBuku">Nama Barang</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputStokBuku" type="number" name="stok" />
                                <label for="inputStokBuku">Stok</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputDeskripsiBuku" type="text" name="deskripsi" />
                                </textarea>
                                <label for="inputDeskripsiBuku">Deskripsi</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputSinopsisBuku" type="text" name="deskripsi_panjang" />
                                </textarea>
                                <label for="inputSinopsisBuku">Deskripsi Lengkap</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputTahunTerbit" type="number" name="harga" />
                                <label for="inputTahunTerbit">Harga</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-control" id="inputKategori" name="kategori">
                                    <option value="Pria">Pakaian Pria</option>
                                    <option value="Wanita">Pakaian Wanita</option>
                                    <option value="Anak">Pakaian Anak</option>
                                    <option value="Perabotan">Perabotan</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Tas">Tas</option>
                                </select>
                                <label for="inputKategori">Kategori</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar" class="form-control" id="inputGambar" />
                                <label for="inputGambar">Gambar Pertama</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar2" class="form-control" id="inputGambar" />
                                <label for="inputGambar">Gambar Kedua</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="tambah">Tambah Barang</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>