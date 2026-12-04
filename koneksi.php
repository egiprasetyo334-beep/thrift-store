<?php
$data = new SQLite3('rause.sqlite');
$data->exec("PRAGMA foreign_keys = ON");

$data->exec("CREATE TABLE IF NOT EXISTS user (
    id_user INTEGER PRIMARY KEY AUTOINCREMENT,
    nama_pengguna TEXT,
    username TEXT,
    password TEXT,
    role TEXT,
    alamat TEXT,
    nama_depan TEXT,
    profil BLOB,
    no TEXT
)");

$data->exec("CREATE TABLE IF NOT EXISTS barang (
    id_barang INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT,
    gambar BLOB,
    gambar2 BLOB,
    harga INTEGER,
    stok INTEGER,
    nilai INTEGER,
    deskripsi TEXT,
    deskripsi_panjang TEXT,
    user_id INTEGER,
    status TEXT,

    FOREIGN KEY (user_id) REFERENCES user(id_user),
    FOREIGN KEY (status) REFERENCES chekout(status)
)");



$data->exec("CREATE TABLE IF NOT EXISTS chekout (
    id_chekout INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    barang_id INTEGER,
    jumlah INTEGER,
    total INTEGER,
    total_harga INTEGER,

    FOREIGN KEY (user_chekout_id) REFERENCES user(id_user)
)");

// $data->exec("CREATE TABLE IF NOT EXISTS transaksi (
//     id_transaksi INTEGER PRIMARY KEY AUTOINCREMENT,
//     user_id INTEGER,
//     barang_id INTEGER,
//     nohp TEXT,
//     alamat TEXT,
//     email TEXT,
//     nama_penerima TEXT,
//     no_jalan TEXT,

//     FOREIGN KEY (user_id) REFERENCES user(id_user),
//     FOREIGN KEY (barang_id) REFERENCES barang(id_barang)
// )");

// $data->exec("CREATE TABLE IF NOT EXISTS favorit (
//     id_favorit INTEGER PRIMARY KEY AUTOINCREMENT,
//     user_id INTEGER,
//     barang_id INTEGER,

//     FOREIGN KEY (user_id) REFERENCES user(id_user),
//     FOREIGN KEY (barang_id) REFERENCES barang(id_barang)
// )");










// $data->exec("INSERT INTO user (nama_pengguna, username, password, role, alamat, nama_depan, nama_belakang) VALUES
//     ('Egi Seto', 'egi03@union.com', 'egi123#', 'Admin', 'Mekarmukti', 'Egi', 'Seto'),
//     ('Andi Saputra', 'andi02@union.com', 'andi123#', 'User', 'Karyamukti', 'Andi', 'Saputra')
// ");

// $data->exec("INSERT INTO barang (nama, gambar, gambar2, kategori, harga, stok, nilai, deskripsi, deskripsi_panjang) VALUES
//     ('Samsung Galaxy S23', 'samsung-s23.jpg', 'samsung-s23-2.jpg', 'Elektronik', '12000', '100', '5', 'Samsung Galaxy S23', 'Samsung Galaxy S23 adalah smartphone flagship terbaru dari Samsung dengan layar Dynamic AMOLED 2X, chipset Snapdragon 8 Gen 2, dan kamera triple 50MP.')
// ");

// $cek = $data->query("SELECT * FROM chekout
//     JOIN user ON chekout.user_chekout_id = user.id_user
//     JOIN barang ON chekout.barang_id = barang.id_barang
//     WHERE user_chekout_id = 2
// ");
// while ($row = $cek->fetchArray(SQLITE3_ASSOC)) {
//     echo $row['id_chekout'] . ". ";
//     echo $row['nama'] . ", <br>";
// }

// $cek2 = $data->query("SELECT * FROM barang");
// while ($row2 = $cek2->fetchArray(SQLITE3_ASSOC)) {
//     echo $row2['id_barang'] . ".";
//     echo $row2['nama'] . ", <br>";
// }

// $data->exec("ALTER TABLE user DROP COLUMN no");
// $data->exec("ALTER TABLE user ADD COLUMN no TEXT");

// $data->exec("INSERT INTO chekout (user_id, barang_id, jumlah) VALUES
//     (4, 4, 5)
// ");

// $data->exec("UPDATE user SET no = 085609968424 WHERE id_user = 8");

// $data->exec("DELETE FROM chekout WHERE id_chekout = 6 AND user_chekout_id = 2");

// $cek = $data->query("SELECT * FROM user");
// while ($row = $cek->fetchArray(SQLITE3_ASSOC)) {
//     print_r($row);
// }

?>