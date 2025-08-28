<?php
$koneksi = new mysqli("localhost", "admin", "password", "db_bukutamu");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$nama = $_POST['nama'];
$instansi = $_POST['instansi'];
$kontak = $_POST['kontak'];
$keperluan = $_POST['keperluan'];

$sql = "INSERT INTO buku_tamu (nama, instansi, kontak, keperluan) 
        VALUES ('$nama','$instansi','$kontak','$keperluan')";

if ($koneksi->query($sql) === TRUE) {
    echo "Terima kasih, data absensi badminton berhasil disimpan.";
} else {
    echo "Error: " . $sql . "<br>" . $koneksi->error;
}

$koneksi->close();
?>
