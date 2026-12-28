<?php 

$harga_buku = 15000;
$jumlah_beli = 3;

$total_harga = $harga_buku * $jumlah_beli;
$diskonn = 5000;

$total_akhir = $total_harga - $diskonn;

echo "total harga yang harus di bayar $total_akhir";

?>