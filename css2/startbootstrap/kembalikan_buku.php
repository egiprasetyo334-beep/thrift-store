<?php
include 'koneksi.php';

$id = $_GET['id'];
$tanggal_kembali = date('d-m-Y');
$data->exec("UPDATE buku SET stok_buku = stok_buku + 1 WHERE id_buku IN (SELECT id_buku FROM pinjam WHERE id_pinjam = '$id')");
$data->exec("UPDATE pinjam SET status = 'Dikembalikan', tanggal_kembali = '$tanggal_kembali' WHERE id_pinjam = '$id'");
echo "<script>alert('Buku berhasil dikembalikan!'); location='index.php?page=histori_peminjaman'</script>";