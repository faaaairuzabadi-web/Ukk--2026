<?php 
session_start();
require_once '../fungsi/helper.php';
if (!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$list_aspirasi = getAllAspirasi([]);
foreach($list_aspirasi as $a) if ($a['id_aspirasi'] == $id) $data = $a;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    updateAspirasi($id, $_POST['status'], $_POST['feedback']);
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengaduan</title>
    <style> body { max-width:700px; margin:20px auto; font-family:Arial; } </style>
</head>
<body>
    <h1>Detail Pengaduan</h1>
    <p><b>Nama Siswa:</b> <?= $data['nama_siswa'] ?> (<?= $data['kelas'] ?>)</p>
    <p><b>Kategori:</b> <?= $data['ket_kategori'] ?></p>
    <p><b>Lokasi:</b> <?= $data['lokasi'] ?></p>
    <p><b>Isi Pengaduan:</b><br><?= $data['ket'] ?></p>

    <hr>
    <h3>Update Status & Feedback</h3>
    <form method="POST">
        <label>Status: </label>
        <select name="status" required>
            <option value="Menunggu" <?= ($data['status'] == 'Menunggu')?'selected':'' ?>>Menunggu</option>
            <option value="Proses" <?= ($data['status'] == 'Proses')?'selected':'' ?>>Proses</option>
            <option value="Selesai" <?= ($data['status'] == 'Selesai')?'selected':'' ?>>Selesai</option>
        </select><br><br>
        <label>Feedback: </label><br>
        <textarea name="feedback" rows="4" style="width:100%"><?= $data['feedback'] ?></textarea><br><br>
        <button type="submit">Simpan</button>
    </form>
    <br><a href="dashboard.php">← Kembali</a>
</body>
</html>