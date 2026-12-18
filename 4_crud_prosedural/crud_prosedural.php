<?php
// 4. CRUD Prosedural (MySQLi)
include "koneksi.php";

// CREATE
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
    mysqli_query($conn, "INSERT INTO tb_pasien (nama, keluhan) VALUES ('$nama', '$keluhan')");
    header("Location: crud_prosedural.php");
    exit;
}

// DELETE
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_pasien WHERE id = $id");
    header("Location: crud_prosedural.php");
    exit;
}

// READ
$data = mysqli_query($conn, "SELECT * FROM tb_pasien ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Prosedural</title>
</head>
<body>
    <h2>CRUD Prosedural</h2>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Pasien" required>
        <input type="text" name="keluhan" placeholder="Keluhan" required>
        <button type="submit" name="tambah">Simpan</button>
    </form>
    <br>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th><th>Nama</th><th>Keluhan</th><th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['keluhan']) ?></td>
            <td><a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
