<?php
// 2. Array

// Indexed Array
$poli = ["Umum", "Gigi", "Anak"];
echo "Poli pertama: " . $poli[0] . "<br>";

// Associative Array
$pasien = [
    "nama" => "Budi Santoso",
    "umur" => 25,
    "keluhan" => "Demam"
];

echo "Nama: " . $pasien["nama"] . ", Keluhan: " . $pasien["keluhan"] . "<br><br>";

// Menampilkan dengan foreach
foreach ($poli as $p) {
    echo "- Poli $p <br>";
}
?>
