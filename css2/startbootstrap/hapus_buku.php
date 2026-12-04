<?php
include 'koneksi.php';

$id = $_GET['id'];
if ($_GET['id']) {
  $data->exec("PRAGMA foreign_keys = OFF");
  $data->exec("DELETE FROM buku WHERE id_buku = '$id'");
  header("location:index.php?page=kelola_buku");
} else {
  $data->exec("PRAGMA foreign_keys = ON");
}
?>