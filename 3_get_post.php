<?php
// 3. GET dan POST
?>
<!-- Contoh Form GET -->
<form method="GET" action="">
    Cari Pasien: <input type="text" name="cari">
    <button type="submit">Cari</button>
</form>

<br>

<!-- Contoh Form POST -->
<form method="POST" action="">
    Nama: <input type="text" name="nama">
    <button type="submit" name="simpan">Kirim</button>
</form>

<br>

<?php
if (isset($_GET['cari'])) {
    echo "Hasil GET: " . htmlspecialchars($_GET['cari']) . "<br>";
}

if (isset($_POST['simpan'])) {
    echo "Hasil POST: " . htmlspecialchars($_POST['nama']);
}
?>
