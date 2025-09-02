<?php
require "koneksi.php";
$query1 = mysqli_query($koneksi, "SELECT * FROM sepatu");

?>
<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sepatu</title>
</head>
<body>
    <?php require "nav.php" ?>

        <div class="container mx-auto p-6 ">
            <h1 class="text-center mt-4">Daftar Sepatu</h1>
            
            <div class="mt-4 text-center">
                <a href="ts.php" class="btn btn-primary">Tambah Data</a>
            </div>

            <div class="mt-4">
                <table class="table table-bordered w-full text-center border border-gray-300">
                    <thead class="bg-gray-200">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $jumlah = 1;
                            while($data = mysqli_fetch_array($query1)){
                        ?>
                        <tr >
                            <td><?= $jumlah; ?></td>
                            <td><?= $data["nama"]; ?></td>
                            <td><?= $data["harga"]; ?></td>
                            <td><?= $data["stok"]; ?></td>
                            <td>
                                <a href="es.php?id_sepatu=<?= $data['id_sepatu']?>" class="btn btn-primary">Edit</a>  |
                                <a href="hs.php?id_sepatu=<?= $data['id_sepatu']?>" class="btn btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php $jumlah++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
</body>
</html>