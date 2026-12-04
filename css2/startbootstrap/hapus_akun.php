<?php
include 'koneksi.php';

$id = $_GET['id'];
if ($_GET['id']) {
  $data->exec("PRAGMA foreign_keys = OFF");
  $data->exec("DELETE FROM user WHERE id_user = '$id'");
  header("location:index.php?page=kelola_akun");
} else {
  $data->exec("PRAGMA foreign_keys = ON");
}
?>