<?php
// 5. OOP (Class, Object, Property, Method)

class Dokter {
    // Property
    public $nama;
    public $spesialis;

    // Method khusus (Constructor)
    public function __construct($nama, $spesialis) {
        $this->nama = $nama;
        $this->spesialis = $spesialis;
    }

    // Method
    public function periksa($pasien) {
        return "Dr. {$this->nama} ({$this->spesialis}) sedang memeriksa {$pasien}.";
    }
}

// Membuat Object
$dokter1 = new Dokter("Andi", "Umum");
echo $dokter1->periksa("Rina");
?>
