<?php
// 1. Function

function hitungDiskon($harga, $persen) {
    $potongan = $harga * ($persen / 100);
    return $harga - $potongan;
}

echo "Harga akhir: Rp " . hitungDiskon(100000, 15); // Output: Rp 85000
?>
