<?php
include 'koneksi.php';
$id_user = $_SESSION['id_user'];
$id = $_GET['id'];

$cek = $data->query("SELECT user.*, barang.* FROM barang
    JOIN user ON barang.user_id = user.id_user
    WHERE user_id = '$id_user' AND id_barang = '$id'
    ORDER BY id_barang DESC
");
$row = $cek->fetchArray();

if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $deskripsi_panjang = $_POST['deskripsi_panjang'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $gambar = $_FILES['gambar']['name'];
    $gambar2 = $_FILES['gambar2']['name'];
    
    
    if ($row) {
        $data->exec("PRAGMA foreign_keys = OFF");
        if ($_POST['stok'] <= 0) {
        	echo "<script>alert('Stok tidak boleh kosong!')</script>";
    	} else if ($gambar == "") {
            $gambar = $row['gambar'];
            $gambar2 = $row['gambar2'];
            $data->exec("UPDATE barang SET nama = '$nama', stok = '$stok', deskripsi = '$deskripsi', deskripsi_panjang = '$deskripsi_panjang', harga = '$harga', kategori = '$kategori', gambar = '$gambar', gambar2 = '$gambar2' WHERE id_barang = '$id'");
            echo "<script>alert('Barang berhasil diubah!'); location='?page=admin-kelola-toko'</script>";
        } else {
            $data->exec("UPDATE barang SET nama = '$nama', stok = '$stok', deskripsi = '$deskripsi', deskripsi_panjang = '$deskripsi_panjang', harga = '$harga', kategori = '$kategori', gambar = '$gambar', gambar2 = '$gambar2' WHERE id_barang = '$id'");
            
            $tmp = $_FILES['gambar']['tmp_name'];
            $path = "img/" . $gambar;
            $tmp2 = $_FILES['gambar2']['tmp_name'];
            $path2 = "img/" . $gambar2;
            
            move_uploaded_file($tmp, $path);
            move_uploaded_file($tmp2, $path2);
            echo "<script>alert('Barang berhasil diubah!'); location='?page=admin-kelola-toko'</script>";
        }
    }
}

?>

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Update Barang</h3></div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputNamaBuku" type="text" name="nama" value="<?= $row['nama'] ?>" required />
                                <label for="inputNamaBuku">Nama Barang</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputStokBuku" type="number" name="stok" value="<?= $row['stok'] ?>" required />
                                <label for="inputStokBuku">Stok</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputDeskripsiBuku" type="text" name="deskripsi" required />
                                    <?= $row['deskripsi'] ?>
                                </textarea>
                                <label for="inputDeskripsiBuku">Deskripsi</label>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="inputSinopsisBuku" type="text" name="deskripsi_panjang" required />
                                    <?= $row['deskripsi_panjang'] ?>
                                </textarea>
                                <label for="inputSinopsisBuku">Deskripsi Lengkap</label>
                            </div>
                            <div class="form-floating mb-3">
                                <select class="form-control" id="inputKategori" name="kategori" required>
                                    <option value="Pria" <?php if ($row['kategori'] == 'Pria') echo 'selected' ?>>Pakaian Pria</option>
                                    <option value="Wanita" <?php if ($row['kategori'] == 'Wanita') echo 'selected' ?>>Pakaian Wanita</option>
                                    <option value="Anak" <?php if ($row['kategori'] == 'Anak') echo 'selected' ?>>Pakaian Anak</option>
                                    <option value="Perabotan" <?php if ($row['kategori'] == 'Perabotan') echo 'selected' ?>>Perabotan</option>
                                    <option value="Elektronik" <?php if ($row['kategori'] == 'Elektronik') echo 'selected' ?>>Elektronik</option>
                                    <option value="Tas" <?php if ($row['kategori'] == 'Tas') echo 'selected' ?>>Tas</option>
                                </select>
                                <label for="inputKategori">Kategori</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input class="form-control" id="inputTahunTerbit" type="number" name="harga" value="<?= $row['harga'] ?>" required />
                                <label for="inputTahunTerbit">Harga</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar" class="form-control" id="inputGambar" />
                                <img src="img/<?= $row['gambar'] ?>" width="100">
                                <label for="inputGambar">Gambar Pertama</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="file" name="gambar2" class="form-control" id="inputGambar" />
                                <img src="img/<?= $row['gambar2'] ?>" width="100">
                                <label for="inputGambar">Gambar Kedua</label>
                            </div>
                            <div class="mt-4 mb-0">
                                <div class="d-grid"><button class="btn btn-primary btn-block" type="submit" name="edit">Update</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>