<?php
// session_start();
$data = new SQLite3('perpustakaan.sqlite');
$data->exec("PRAGMA foreign_keys = ON");

// Table User
$data->exec("CREATE TABLE IF NOT EXISTS user (
  id_user INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_pengguna TEXT,
  username TEXT,
  password TEXT,
  role TEXT,
  alamat TEXT,
  nama_depan TEXT,
  nama_belakang TEXT,
  id_bahasa INTEGER,
  waktu_login TEXT,
  jam_login INTEGER,

  FOREIGN KEY (id_bahasa) REFERENCES bahasa(id_bahasa)
)");

// Table Buku
$data->exec("CREATE TABLE IF NOT EXISTS buku (
  id_buku INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_buku TEXT,
  gambar_buku BLOB,
  gambar2 BLOB,
  kategori_buku TEXT,
  stok_buku INTEGER,
  nama_penulis TEXT,
  deskripsi_buku TEXT,
  tahun_terbit TEXT,
  sinopsis TEXT
)");

// Table Favorit
$data->exec("CREATE TABLE IF NOT EXISTS favorit (
  id_favorit INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER,
  buku_id INTEGER,
  waktu_login INTEGER,
  
  FOREIGN KEY (user_id) REFERENCES user(id_user),
  FOREIGN KEY (buku_id) REFERENCES buku(id_buku)
)");

// Tabel Bahasa
$data->exec("CREATE TABLE IF NOT EXISTS bahasa (
  id_bahasa INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_bahasa TEXT,
  user_id INTEGER,

  FOREIGN KEY (user_id) REFERENCES user(id_user)
)");

// Table Rating
$data->exec("CREATE TABLE IF NOT EXISTS rating (
  id_rating INTEGER PRIMARY KEY AUTOINCREMENT,
  id_user INTEGER,
  id_buku INTEGER,
  review TEXT,
  bintang INTEGER,

  FOREIGN KEY (id_user) REFERENCES user(id_user),
  FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
)");

// Table Peminjaman
$data->exec("CREATE TABLE IF NOT EXISTS pinjam (
  id_pinjam INTEGER PRIMARY KEY AUTOINCREMENT,
  id_user INTEGER,
  id_buku INTEGER,
  tanggal_pinjam TEXT,
  deadline TEXT,
  tanggal_kembali TEXT,
  status TEXT,

  FOREIGN KEY (id_user) REFERENCES user(id_user),
  FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
)");

// $data->exec("INSERT INTO user (nama_pengguna, username, password, role, alamat) VALUES
//   ('Andi Pratama', 'andi@123', 'andi123', 'User', 'Bandar Lampung'),
//   ('Budi Santoso', 'budi@234', 'budi123', 'User', 'Jakarta'),
//   ('Citra Dewi', 'citra@345', 'citra123', 'User', 'Surabaya'),
//   ('Egi Seto', 'egi@456', 'egi123', 'Admin', 'Lampung Timur')
// ");

// $data->exec("INSERT INTO buku (nama_buku, kategori_buku, stok_buku, nama_penulis, deskripsi_buku, tahun_terbit) VALUES
//   ('Bumi Manusia', 'Fiksi', 10, 'Pramoedya Ananta Toer', 'Bumi Manusia adalah novel yang ditulis oleh Pramoedya Ananta Toer.', '1980'),
//   ('Negeri 5 Menara', 'Fiksi', 15, 'Ahmad Fuadi', 'Negeri 5 Menara adalah novel yang ditulis oleh Ahmad Fuadi.', '1982'),
//   ('Laskar Pelangi', 'Fiksi', 20, 'Andrea Hirata', 'Laskar Pelangi adalah novel yang ditulis oleh Andrea Hirata.', '2005'),
//   ('Perahu Kertas', 'Fiksi', 25, 'Dewi Lestari', 'Perahu Kertas adalah novel yang ditulis oleh Dewi Lestari.', '2009')
// ");

// $data->exec("INSERT INTO user (nama_pengguna, username, password, role, alamat) VALUES
//   ('Egi Seto', 'egi03@union.com', 'egi123', 'Admin', 'Mekarmukti, Sekampung, Lampung Timur')
// ");

// $data->exec("INSERT INTO bahasa (nama_bahasa) VALUES
//   ('Indonesia'),
//   ('English')
// ");

// $data->exec("DELETE FROM user WHERE id_user = 5");