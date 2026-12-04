<?php
include 'koneksi.php';

$data->exec("DELETE FROM buku");
header("location:index.php?page=kelola_buku");
?>