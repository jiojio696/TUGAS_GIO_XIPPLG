<?php
class Pasien {
    private $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "db_klinik");
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function tampilSemua() {
        return $this->conn->query("SELECT * FROM pasien ORDER BY id DESC");
    }

    public function ambilById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pasien WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambah($nama, $umur, $poli, $keluhan) {
        $stmt = $this->conn->prepare("INSERT INTO pasien (nama, umur, poli, keluhan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siss", $nama, $umur, $poli, $keluhan);
        return $stmt->execute();
    }

    public function update($id, $nama, $umur, $poli, $keluhan) {
        $stmt = $this->conn->prepare("UPDATE pasien SET nama = ?, umur = ?, poli = ?, keluhan = ? WHERE id = ?");
        $stmt->bind_param("sissi", $nama, $umur, $poli, $keluhan, $id);
        return $stmt->execute();
    }

    public function hapus($id) {
        $stmt = $this->conn->prepare("DELETE FROM pasien WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
