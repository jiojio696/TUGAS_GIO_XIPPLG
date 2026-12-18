<?php
require_once 'Pasien.php';
$pasienObj = new Pasien();

$id = (int) ($_GET['id'] ?? 0);
$data = $pasienObj->ambilById($id);

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $pasienObj->update($id, $_POST['nama'], (int)$_POST['umur'], $_POST['poli'], $_POST['keluhan']);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pasien - Klinik CRUD</title>
    <style>
        :root { --bg: #0f172a; --card: #1e293b; --border: #334155; --text: #f8fafc; --accent: #38bdf8; }
        * { box-sizing: border-box; font-family: system-ui, sans-serif; }
        body { background: var(--bg); color: var(--text); margin: 0; padding: 32px 16px; }
        .container { max-width: 480px; margin: 0 auto; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 24px; }
        h2 { margin-top: 0; font-size: 1.4rem; }
        label { display: block; margin: 12px 0 6px; font-size: 0.85rem; color: #94a3b8; }
        input, select { width: 100%; padding: 10px 12px; border-radius: 6px; border: 1px solid var(--border); background: #0f172a; color: var(--text); }
        .actions { display: flex; gap: 10px; margin-top: 20px; align-items: center; }
        button { padding: 10px 18px; border-radius: 6px; border: none; background: var(--accent); color: #0f172a; font-weight: 600; cursor: pointer; }
        a { color: #94a3b8; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Edit Data Pasien</h2>
            <form method="POST">
                <label>Nama Pasien</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

                <label>Umur</label>
                <input type="number" name="umur" value="<?= $data['umur'] ?>" required>

                <label>Poli</label>
                <select name="poli">
                    <option value="Umum" <?= $data['poli'] == 'Umum' ? 'selected' : '' ?>>Poli Umum</option>
                    <option value="Gigi" <?= $data['poli'] == 'Gigi' ? 'selected' : '' ?>>Poli Gigi</option>
                    <option value="Anak" <?= $data['poli'] == 'Anak' ? 'selected' : '' ?>>Poli Anak</option>
                </select>

                <label>Keluhan</label>
                <input type="text" name="keluhan" value="<?= htmlspecialchars($data['keluhan']) ?>" required>

                <div class="actions">
                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="index.php">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
