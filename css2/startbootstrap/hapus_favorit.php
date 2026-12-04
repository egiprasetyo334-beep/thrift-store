<?php
include 'koneksi.php';

$id = $_GET['id'];
$data->exec("DELETE FROM favorit WHERE id_favorit = '$id'");
header("location:index.php?page=buku_favorit");
?>