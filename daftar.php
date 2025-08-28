<?php
$koneksi = new mysqli("localhost", "admin", "password", "db_bukutamu");

// ambil filter tanggal
$mulai = isset($_GET['mulai']) ? $_GET['mulai'] : '';
$akhir = isset($_GET['akhir']) ? $_GET['akhir'] : '';

// query default
$sql = "SELECT * FROM buku_tamu";

// jika ada filter
if ($mulai && $akhir) {
    $sql .= " WHERE DATE(waktu) BETWEEN '$mulai' AND '$akhir'";
}

$sql .= " ORDER BY waktu DESC";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Hadir Badminton</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2 class="mb-4">Daftar Hadir Badminton</h2>

  <!-- Filter Tanggal -->
  <form class="row g-3 mb-4" method="get">
    <div class="col-auto">
      <label class="form-label">Mulai</label>
      <input type="date" name="mulai" value="<?= $mulai ?>" class="form-control">
    </div>
    <div class="col-auto">
      <label class="form-label">Sampai</label>
      <input type="date" name="akhir" value="<?= $akhir ?>" class="form-control">
    </div>
    <div class="col-auto align-self-end">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="daftar.php" class="btn btn-secondary">Reset</a>
    </div>
    <div class="col-auto align-self-end">
      <a href="export.php?mulai=<?= $mulai ?>&akhir=<?= $akhir ?>" class="btn btn-success">Export Excel</a>
    </div>
  </form>

  <!-- Tabel Buku Tamu -->
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Instansi</th>
        <th>Kontak</th>
        <th>Keperluan</th>
        <th>Waktu</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['instansi'] ?></td>
        <td><?= $row['kontak'] ?></td>
        <td><?= $row['keperluan'] ?></td>
        <td><?= $row['waktu'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
