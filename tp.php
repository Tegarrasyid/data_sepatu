<?php
require "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama   = htmlspecialchars($_POST['nama']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $email  = htmlspecialchars($_POST['email']);
    $telfon = htmlspecialchars($_POST['telfon']);

    $query = "INSERT INTO konsumen (nama, alamat, email, telfon) 
              VALUES ('$nama', '$alamat', '$email', '$telfon')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Data konsumen berhasil ditambahkan');
                window.location.href='pembeli.php';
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
    <title>Tambah Konsumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
          crossorigin="anonymous">
</head>
<body>
    <?php require "nav.php"; ?>
    <div class="container">
        <h2 class="mt-4">Form Tambah Konsumen</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Konsumen</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telfon</label>
                <input type="number" name="telfon" class="form-control" required>
            </div>
            <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
