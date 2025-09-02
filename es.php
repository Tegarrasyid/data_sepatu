<?php
require "koneksi.php";

if (isset($_GET['id_sepatu'])) {
    $id = intval($_GET['id_sepatu']);
    $result = mysqli_query($koneksi, "SELECT * FROM sepatu WHERE id_sepatu='$id'");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data tidak ditemukan!");
    }
} else {
    die("ID tidak ada di URL!");
}

if (isset($_POST['update'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $stok  = intval($_POST['stok']);
    $harga = intval($_POST['harga']);

    $query = "UPDATE sepatu 
              SET nama='$nama', stok='$stok', harga='$harga' 
              WHERE id_sepatu='$id'";
    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>
                alert('Data sepatu berhasil diubah');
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
    <title>Edit Sepatu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <?php require "nav.php"; ?>
    <div class="container">
        <h2 class="mt-4">Edit Data Sepatu</h2>
        <form action="" method="POST">
            <label>Nama Sepatu:</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" class="form-control" required><br><br>

            <label>Stok:</label><br>
            <input type="number" name="stok" value="<?= $data['stok']; ?>" class="form-control" required><br><br>

            <label>Harga:</label><br>
            <input type="number" name="harga" value="<?= $data['harga']; ?>" class="form-control" required><br><br>

            <button class="btn btn-primary" type="submit" name="update">Update</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
