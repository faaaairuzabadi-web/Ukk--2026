<?php require_once 'fungsi/helper.php'; 
$hasil = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST') $hasil = cekStatusAspirasi($_POST['nis']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cek Status Pengaduan</title>
    <style>
        body { max-width:800px; margin:20px auto; font-family:Arial; }
        table { width:100%; border-collapse:collapse; margin:20px 0; }
        table, th, td { border:1px solid #ddd; padding:8px; }
        th { background:#f2f2f2; }
        .Menunggu { color:#ffc107; font-weight:bold; }
        .Proses { color:#17a2b8; font-weight:bold; }
        .Selesai { color:#28a745; font-weight:bold; }
    </style>
</head>
<body>
    <h1>Cek Status Pengaduan</h1>
    <form method="POST">
        <label>Masukkan NIS Anda: </label>
        <input type="number" name="nis" required style="width:200px; padding:8px">
        <button type="submit" style="padding:8px 15px">Cek Status</button>
    </form>

    <?php if ($hasil !== null): ?>
    <hr>
    <?php if (empty($hasil)): ?>
        <p>❌ Tidak ada pengaduan dengan NIS tersebut</p>
    <?php else: ?>
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Isi Pengaduan</th>
            <th>Status</th>
            <th>Feedback Admin</th>
        </tr>
        <?php foreach($hasil as $data): ?>
        <tr>
            <td><?= $data['tgl_pengaduan'] ?></td>
            <td><?= $data['ket_kategori'] ?></td>
            <td><?= $data['lokasi'] ?></td>
            <td><?= $data['ket'] ?></td>
            <td class="<?= $data['status'] ?>"><?= $data['status'] ?></td>
            <td><?= $data['feedback'] ?: '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
    <?php endif; ?>
    <br><a href="index.php">← Kembali</a>
</body>
</html>