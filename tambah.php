<?php
require "koneksi.php";

// Proses tambah penjualan
if (isset($_POST['simpan'])) {
    $id_konsumen = $_POST['id_konsumen'];
    $id_sepatu   = $_POST['id_sepatu'];
    $qty         = $_POST['qty'];

    // ambil harga sepatu
    $sepatu = mysqli_query($koneksi, "SELECT harga FROM sepatu WHERE id_sepatu='$id_sepatu'");
    $data_sepatu = mysqli_fetch_assoc($sepatu);
    $harga = $data_sepatu['harga'];

    $subtotal = $qty * $harga;
    $tanggal = date("Y-m-d");

    // simpan ke tabel penjualan
    mysqli_query($koneksi, "INSERT INTO penjualan (id_konsumen, tanggal, total) VALUES ('$id_konsumen', '$tanggal', 0)");
    $id_jual = mysqli_insert_id($koneksi);

    // simpan ke detail
    mysqli_query($koneksi, "INSERT INTO penjualan_detail (id_jual, id_sepatu, qty, subtotal) 
                            VALUES ('$id_jual', '$id_sepatu', '$qty', '$subtotal')");

    // update total
    mysqli_query($koneksi, "UPDATE penjualan p 
                            SET p.total = (
                                SELECT SUM(d.subtotal) 
                                FROM penjualan_detail d 
                                WHERE d.id_jual = p.id_jual
                            )
                            WHERE p.id_jual = '$id_jual'");

    echo "<script>
            alert('Penjualan berhasil disimpan');
            window.location.href='index.php';
          </script>";
    exit;
}

// ambil data konsumen dan sepatu untuk dropdown
$konsumen = mysqli_query($koneksi, "SELECT * FROM konsumen");
$sepatu   = mysqli_query($koneksi, "SELECT * FROM sepatu");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Tambah Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php require "nav.php"; ?>

  <div class="container mt-5">
    <h2 class="mb-4">Form Tambah Penjualan</h2>
    <form action="" method="POST">
      
      <!-- Pilih Konsumen -->
      <div class="mb-3">
        <label for="id_konsumen" class="form-label">Konsumen</label>
        <select name="id_konsumen" id="id_konsumen" class="form-control" required>
          <option value="">-- Pilih Konsumen --</option>
          <?php while($k = mysqli_fetch_assoc($konsumen)){ ?>
            <option value="<?= $k['id_konsumen']; ?>"><?= $k['nama']; ?></option>
          <?php } ?>
        </select>
      </div>

      <!-- Pilih Sepatu -->
      <div class="mb-3">
        <label for="id_sepatu" class="form-label">Sepatu</label>
        <select name="id_sepatu" id="id_sepatu" class="form-control" required>
          <option value="">-- Pilih Sepatu --</option>
          <?php while($s = mysqli_fetch_assoc($sepatu)){ ?>
            <option value="<?= $s['id_sepatu']; ?>"><?= $s['nama']; ?> - Rp<?= number_format($s['harga']); ?></option>
          <?php } ?>
        </select>
      </div>

      <!-- Jumlah -->
      <div class="mb-3">
        <label for="qty" class="form-label">Jumlah Dibeli</label>
        <input type="number" name="qty" id="qty" class="form-control" min="1" required>
      </div>

      <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
