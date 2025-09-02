<?php
require "koneksi.php";

// Proses tambah data sepatu
if (isset($_POST['simpan'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $stok  = intval($_POST['stok']);
    $harga = intval($_POST['harga']);

    $query = "INSERT INTO sepatu (nama, stok, harga) 
              VALUES ('$nama', '$stok', '$harga')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Data sepatu berhasil ditambahkan');
                window.location.href='sepatu.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Sepatu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php require "nav.php"; ?>
    <div class="container">
        <h2 class="mt-4">Form Tambah Sepatu</h2>
        <form action="" method="POST">
            <label>Nama Sepatu:</label><br>
            <input type="text" name="nama" class="form-control" required><br><br>

            <label>Stok:</label><br>
            <input type="number" name="stok" class="form-control" required><br><br>

            <label>Harga:</label><br>
            <input type="number" name="harga" class="form-control" required><br><br>

            <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
