<?php
include 'koneksi.php';

$id = $_GET['id'];
$data->exec("UPDATE pinjam SET status = 'Dipinjam' WHERE id_pinjam = '$id'");
echo  "<script>alert('Buku berhasil dikonfirmasi!');location='index.php?page=daftar_pinjaman'</script>";