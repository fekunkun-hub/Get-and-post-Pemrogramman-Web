<?php
$saldoAwal = $_POST['saldoAwal'];
$bungaPersen = $_POST['bunga'];
$bulan = $_POST['bulan'];

$bunga = $bungaPersen / 100;

$totalBunga = $saldoAwal * $bunga * $bulan;

$saldoAkhir = $saldoAwal + $totalBunga;

echo "<h2>Hasil Perhitungan</h2>";
echo "Saldo awal: Rp. ".number_format($saldoAwal,0,',','.')."<br>";
echo "Bunga per bulan: ".$bungaPersen."%<br>";
echo "Lama menabung: ".$bulan." bulan<br><br>";
echo "<b>Saldo akhir setelah ".$bulan." bulan adalah: Rp. ".number_format($saldoAkhir,2,',','.').",-</b><br><br>";
echo "<a href='input soal1.html'>← Kembali ke Form</a>";
?>