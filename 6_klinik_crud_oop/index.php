<?php
require_once 'Pasien.php';
$pasienObj = new Pasien();

// Create
if (isset($_POST['simpan'])) {
    $pasienObj->tambah($_POST['nama'], (int)$_POST['umur'], $_POST['poli'], $_POST['keluhan']);
    header("Location: index.php");
    exit;
}

// Delete
if (isset($_GET['hapus'])) {
    $pasienObj->hapus((int)$_GET['hapus']);
    header("Location: index.php");
    exit;
}

$dataPasien = $pasienObj->tampilSemua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Klinik CRUD - OOP</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #38bdf8;
            --danger: #f43f5e;
        }
        * { box-sizing: border-box; font-family: system-ui, sans-serif; }
        body { background: var(--bg); color: var(--text); margin: 0; padding: 32px 16px; }
        .container { max-width: 900px; margin: 0 auto; }
        h2 { margin-top: 0; font-size: 1.5rem; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 20px; margin-bottom: 24px; }
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; }
        input, select, button { padding: 10px 12px; border-radius: 6px; border: 1px solid var(--border); background: #0f172a; color: var(--text); font-size: 0.9rem; }
        button { background: var(--accent); color: #0f172a; font-weight: 600; border: none; cursor: pointer; }
        button:hover { opacity: 0.9; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        th { color: var(--muted); font-weight: 600; }
        a { text-decoration: none; font-size: 0.85rem; margin-right: 10px; }
        .edit { color: var(--accent); }
        .hapus { color: var(--danger); }
    </style>
</head>
<body>
    <div class="container">
        <h2>Klinik CRUD (OOP)</h2>

        <div class="card">
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Pasien" required>
                <input type="number" name="umur" placeholder="Umur" required>
                <select name="poli">
                    <option value="Umum">Poli Umum</option>
                    <option value="Gigi">Poli Gigi</option>
                    <option value="Anak">Poli Anak</option>
                </select>
                <input type="text" name="keluhan" placeholder="Keluhan" required>
                <button type="submit" name="simpan">Tambah</button>
            </form>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Poli</th>
                        <th>Keluhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($p = $dataPasien->fetch_assoc()) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['nama']) ?></td>
                        <td><?= $p['umur'] ?> th</td>
                        <td><?= htmlspecialchars($p['poli']) ?></td>
                        <td><?= htmlspecialchars($p['keluhan']) ?></td>
                        <td>
                            <a class="edit" href="edit.php?id=<?= $p['id'] ?>">Edit</a>
                            <a class="hapus" href="?hapus=<?= $p['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
