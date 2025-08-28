<?php
$koneksi = new mysqli("localhost", "admin", "password", "db_bukutamu");

$mulai = isset($_GET['mulai']) ? $_GET['mulai'] : '';
$akhir = isset($_GET['akhir']) ? $_GET['akhir'] : '';

$sql = "SELECT * FROM buku_tamu";
if ($mulai && $akhir) {
    $sql .= " WHERE DATE(waktu) BETWEEN '$mulai' AND '$akhir'";
}
$sql .= " ORDER BY waktu DESC";
$result = $koneksi->query($sql);

// header untuk download excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=buku_tamu.xls");

echo "Nama\tInstansi\tKontak\tKeperluan\tWaktu\n";
while ($row = $result->fetch_assoc()) {
    echo $row['nama']."\t".$row['instansi']."\t".$row['kontak']."\t".$row['keperluan']."\t".$row['waktu']."\n";
}
