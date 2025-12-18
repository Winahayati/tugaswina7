<?php
include_once '../controllers/MahasiswaController.php';
$controller = new MahasiswaController();

// Logika Hapus
if (isset($_GET['hapus'])) {
    if ($controller->hapus($_GET['hapus'])) {
        header("Location: index.php?pesan=Data_Berhasil_Dihapus");
        exit;
    }
}

// Logika Tambah
if (isset($_POST['tambah'])) {
    if ($controller->tambah($_POST['nama'], $_POST['nim'], $_POST['jurusan'])) {
        header("Location: index.php?pesan=Data_Berhasil_Disimpan");
        exit;
    }
}

$data = $controller->index();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f7f9; margin: 0; padding: 30px; }
        .container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 1000px; margin: auto; }
        
        h2 { color: #2c3e50; margin-bottom: 20px; border-left: 5px solid #3498db; padding-left: 15px; }
        
        /* Notifikasi Berhasil */
        .alert { padding: 12px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px; font-size: 14px; }
        
        /* Gaya Form Input */
        .form-inline { display: flex; gap: 10px; margin-bottom: 30px; align-items: center; background: #f9f9f9; padding: 15px; border-radius: 8px; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input[name="nama"] { flex: 2; }
        input[name="nim"] { flex: 1; }
        select { flex: 1; background: white; }
        .btn-add { background-color: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-add:hover { background-color: #219150; }

        /* GAYA TABEL TERSTRUKTUR */
        table { width: 100%; border-collapse: collapse; overflow: hidden; border: 1px solid #e0e0e0; }
        th { background-color: #34495e; color: white; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #444; font-size: 14px; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        tr:hover { background-color: #f1f4f6; }

        /* Tombol Aksi */
        .btn-group { display: flex; gap: 5px; justify-content: center; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 3px; font-size: 12px; font-weight: 600; text-align: center; border: 1px solid transparent; }
        .btn-edit { background-color: #ebf5ff; color: #007bff; border-color: #cce5ff; }
        .btn-edit:hover { background-color: #007bff; color: white; }
        .btn-hapus { background-color: #fff5f5; color: #e53e3e; border-color: #fed7d7; }
        .btn-hapus:hover { background-color: #e53e3e; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>Data Mahasiswa</h2>

    <?php if (isset($_GET['pesan'])): ?>
        <div class="alert">✓ <?= str_replace('_', ' ', $_GET['pesan']) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-inline">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="nim" placeholder="NIM" required>
        <select name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
        </select>
        <button type="submit" name="tambah" class="btn-add">Tambah Data</button>
    </form>

    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
                <th style="width: 150px; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            while ($row = $data->fetch(PDO::FETCH_ASSOC)): 
            ?>
            <tr>
                <td style="text-align: center; color: #888;"><?= $no++ ?></td>
                <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                <td><code style="background: #f0f0f0; padding: 2px 5px; border-radius: 3px;"><?= htmlspecialchars($row['nim']) ?></code></td>
                <td><?= htmlspecialchars($row['jurusan']) ?></td>
                <td>
                    <div class="btn-group">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="index.php?hapus=<?= $row['id'] ?>" class="btn btn-hapus" onclick="return confirm('Hapus data <?= $row['nama'] ?>?')">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>