<?php
include "koneksi.php";
$id = $_GET['id_konsumen'];
$sql = "DELETE FROM konsumen WHERE id_konsumen = '$id' ";
$query = mysqli_query($koneksi, $sql);

if ($query) {
    header("location:pembeli.php?hapus=sukses");
} else {
    header("location:hapus.php?hapus=gagal");
}

?>
