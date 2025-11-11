<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran</title>
</head>
<body>
<?php

$nama = $_POST['nama'];
$tempat = $_POST['tempat'];
$tanggal = $_POST['tanggal'];
$bulan = $_POST['bulan'];
$tahun = $_POST['tahun'];
$alamat = $_POST['alamat'];
$jk = $_POST['jk'];
$sekolah = $_POST['sekolah'];
$nilai = $_POST['nilai'];

echo "<h3>Terima kasih $nama sudah daftar di Universitas</h2>";
echo "<p>Berikut data yang kamu isi:</p>";
echo "<b>Nama Lengkap:</b> $nama <br>";
echo "<b>Tempat Lahir:</b> $tempat <br>";
echo "<b>Tanggal Lahir:</b> $tanggal - $bulan - $tahun <br>";
echo "<b>Alamat Rumah:</b> $alamat <br>";
echo "<b>Jenis Kelamin:</b> $jk <br>";
echo "<b>Asal Sekolah:</b> $sekolah <br>";
echo "<b>Nilai UAN:</b> $nilai <br><br>";

echo "Data kamu udah masuk ke sistem, kamu akan menjadi mahasigma!";
?>
</body>
</html>