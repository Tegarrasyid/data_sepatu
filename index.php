<?php
require "koneksi.php";
$query = mysqli_query($koneksi, "SELECT 
    d.id_detail,
    k.nama AS nama_konsumen,
    s.nama AS nama_sepatu,
    s.stok,
    d.qty,
    d.subtotal,
    l.waktu_transaksi
FROM penjualan_detail d
JOIN penjualan p ON d.id_jual = p.id_jual
JOIN konsumen k ON p.id_konsumen = k.id_konsumen
JOIN sepatu s ON d.id_sepatu = s.id_sepatu
JOIN log_transaksi l ON p.id_jual = l.id_log
");

$query1 = mysqli_query($koneksi, "SELECT * FROM sepatu");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php require "nav.php" ?>

    <div class="container mx-auto p-6 ">
            <h1 class="text-center mt-4">Daftar Penjualan Sepatu</h1>
            
            <div class="mt-4 text-center">
                <a href="tambah.php" class="btn btn-primary">Tambah Data</a>
            </div>

            <div class="mt-4">
                <table class="table table-bordered w-full text-center border border-gray-300">
                    <thead class="bg-gray-200">
                        <tr>
                            <th>No</th>
                            <th>Pembeli</th>
                            <th>Nama Barang</th>
                            <th>Total Harga</th>
                            <th>Stok</th>
                            <th>Jumlah Beli</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $jumlah = 1;
                            while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr >
                            <td><?= $jumlah; ?></td>
                            <td><?= $data["nama_konsumen"]; ?></td>
                            <td><?= $data["nama_sepatu"]; ?></td>
                            <td><?= $data["subtotal"]; ?></td>
                            <td><?= $data["stok"]; ?></td>
                            <td><?= $data["qty"]; ?></td>
                        </tr>
                        <?php $jumlah++; } ?>
                    </tbody>
                </table>
            </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>