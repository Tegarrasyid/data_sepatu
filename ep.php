<?php
require "koneksi.php";

// ambil id dari URL
if (isset($_GET['id_konsumen'])) {
    $id = $_GET['id_konsumen'];
    $result = mysqli_query($koneksi, "SELECT * FROM konsumen WHERE id_konsumen='$id'");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data tidak ditemukan!");
    }
} else {
    die("ID tidak ada di URL!");
}

// Proses update
if (isset($_POST['update'])) {
    $nama   = htmlspecialchars($_POST['nama']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $email  = htmlspecialchars($_POST['email']);
    $telfon = htmlspecialchars($_POST['telfon']);

    $query = "UPDATE konsumen 
              SET nama='$nama', alamat='$alamat', email='$email', telfon='$telfon' 
              WHERE id_konsumen='$id'";
    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>
                alert('Data konsumen berhasil diubah');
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
    <title>Edit Konsumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
          crossorigin="anonymous">
</head>
<body>
    <?php require "nav.php"; ?>
    <div class="container">
        <h2 class="mt-4">Edit Konsumen</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Konsumen</label>
                <input class="form-control" type="text" name="nama" 
                       value="<?= htmlspecialchars($data['nama']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input class="form-control" type="text" name="alamat" 
                       value="<?= htmlspecialchars($data['alamat']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" 
                       value="<?= htmlspecialchars($data['email']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telfon</label>
                <input class="form-control" type="number" name="telfon" 
                       value="<?= htmlspecialchars($data['telfon']); ?>" required>
            </div>
            <button class="btn btn-primary" type="submit" name="update">Update</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
