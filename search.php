<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <title>Search</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php require "nav.php"; ?>
    <div class="container">
        <h2 class="mt-4">Cari Data</h2>
        <form method="GET">
        <input class="" type="text" name="keyword" placeholder="Cari nama pembeli atau ID sepatu"
                value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
        <button class="btn btn-primary" type="submit">Cari</button>
        </form>

        <br>
        <table class="table table-bordered w-full text-center border border-gray-300">
        <tr>
            <th>No</th>
            <th>ID Sepatu</th>
            <th>Nama Pembeli</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>

        <?php
        $no = 1; // perbaikan: gunakan $no (bukan $по)

        if (isset($_GET['keyword']) && $_GET['keyword'] !== '') {
            // hindari SQL injection
            $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);

            $sql = "
            SELECT s.id_sepatu, k.nama, s.harga, s.stok
            FROM penjualan pj
            JOIN konsumen k ON pj.id_konsumen = k.id_konsumen
            JOIN penjualan_detail pd ON pj.id_jual = pd.id_jual
            JOIN sepatu s ON pd.id_sepatu = s.id_sepatu
            WHERE k.nama LIKE '%$keyword%'
            ";

            $query = mysqli_query($koneksi, $sql);

            if (!$query) {
                echo "<tr><td colspan='5'>Query error: " . htmlspecialchars(mysqli_error($koneksi)) . "</td></tr>";
            } elseif (mysqli_num_rows($query) === 0) {
                echo "<tr><td colspan='5'>Data tidak ditemukan.</td></tr>";
            } else {
                while ($row = mysqli_fetch_assoc($query)) {
                    echo "<tr>
                            <td>" . $no++ . "</td>
                            <td>" . htmlspecialchars($row['id_sepatu']) . "</td>
                            <td>" . htmlspecialchars($row['nama']) . "</td>
                            <td>" . htmlspecialchars($row['harga']) . "</td>
                            <td>" . htmlspecialchars($row['stok']) . "</td>
                        </tr>";
                }
            }
        }
        ?>
    </div>
</table>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
