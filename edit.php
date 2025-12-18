<?php
// 1. Inisialisasi Controller
include_once '../controllers/MahasiswaController.php';
$controller = new MahasiswaController();

// 2. LOGIKA MENGAMBIL DATA (Tampil di Form)
// Mengambil ID dari URL (contoh: edit.php?id=6)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $mhs = $controller->detail($id); // Mencari data berdasarkan ID
    
    // Jika data tidak ditemukan, balikkan ke index
    if (!$mhs) {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

// 3. LOGIKA MENYIMPAN PERUBAHAN (Update)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];
    
    if ($controller->ubah($id, $nama, $nim, $jurusan)) {
        // Redirect kembali ke index.php tanpa "/" agar tidak error 404
        header("Location: index.php?pesan=Data_Berhasil_Diubah");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Data Mahasiswa</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; padding: 40px; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 400px; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #4a69bd; color: white; border: none; cursor: pointer; }
        .btn-back { display: block; text-align: center; text-decoration: none; color: #666; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Data Mahasiswa</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $mhs['id'] ?>">

        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($mhs['nama']) ?>" required>

        <label>NIM:</label>
        <input type="text" name="nim" value="<?= htmlspecialchars($mhs['nim']) ?>" required>

        <label>Jurusan:</label>
        <select name="jurusan" required>
            <option value="Teknik Informatika" <?= $mhs['jurusan'] == 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
            <option value="Sistem Informasi" <?= $mhs['jurusan'] == 'Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
        </select>

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="index.php" class="btn-back">Batal & Kembali</a>
    </form>
</div>

</body>
</html>