<?php
include "koneksi.php";
$id = $_GET['id_sepatu'];
$sql = "DELETE FROM sepatu WHERE id_sepatu = '$id' ";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:sepatu.php?hapus=sukses");
} else {
    header("location:hapus.php?hapus=gagal");
}

?>
