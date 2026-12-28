<?php

function hitungTotal($harga, $jumlah) {
           $total = $harga * $jumlah;
           return $total;
}

$bayar = hitungTotal(10000, 4);
echo "Total yang harus kamu bayar adalah $bayar"

?>