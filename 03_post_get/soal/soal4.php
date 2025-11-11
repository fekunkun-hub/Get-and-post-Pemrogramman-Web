<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran</title>
</head>
<body>
<?php
$nama = $_GET['nama'];
$tempat = $_GET['tempat'];
$tanggal = $_GET['tanggal'];
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
$alamat = $_GET['alamat'];
$jk = $_GET['jk'];
$sekolah = $_GET['sekolah'];
$nilai = $_GET['nilai'];

echo "<h3>Terima kasih $nama sudah mendaftar di Universitas</h3>";
echo "<p>Berikut data yang kamu isi:</p>";
echo "<b>Nama Lengkap:</b> $nama <br>";
echo "<b>Tempat Lahir:</b> $tempat <br>";
echo "<b>Tanggal Lahir:</b> $tanggal - $bulan - $tahun <br>";
echo "<b>Alamat Rumah:</b> $alamat <br>";
echo "<b>Jenis Kelamin:</b> $jk <br>";
echo "<b>Asal Sekolah:</b> $sekolah <br>";
echo "<b>Nilai UAN:</b> $nilai <br><br>";

echo "Data kamu berhasil dikirim melalui metode <b>GET</b> dan sekarang tampil di URL browser.";
?>
</body>
</html>