<?php 
session_start();
require_once '../fungsi/helper.php';
if (!isset($_SESSION['admin'])) header("Location: login.php");

// Filter Data
$filter = [];
if (isset($_GET['tanggal']) && !empty($_GET['tanggal'])) $filter['tanggal'] = $_GET['tanggal'];
if (isset($_GET['kategori']) && !empty($_GET['kategori'])) $filter['kategori'] = $_GET['kategori'];

$semua_aspirasi = getAllAspirasi($filter);
$kategori = getKategori();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body { max-width:1000px; margin:20px auto; font-family:Arial; }
        table { width:100%; border-collapse:collapse; margin:20px 0; }
        table, th, td { border:1px solid #ddd; padding:8px; }
        th { background:#f2f2f2; }
        .nav { text-align:right; margin-bottom:20px; }
        .filter { background:#f8f9fa; padding:15px; margin-bottom:20px; }
    </style>
</head>
<body>
    <div class="nav">
        Halo, <?= $_SESSION['admin'] ?> | <a href="logout.php">Logout</a>
    </div>

    <h1>Dashboard Admin</h1>
    <div class="filter">
        <b>Filter Data:</b><br><br>
        <form method="GET">
            <label>Tanggal: </label>
            <input type="date" name="tanggal" value="<?= @$_GET['tanggal'] ?>">
            <label>Kategori: </label>
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <?php foreach($kategori as $kat): ?>
                <option value="<?= $kat['id_kategori'] ?>" <?= (@$_GET['kategori'] == $kat['id_kategori'])?'selected':'' ?>><?= $kat['ket_kategori'] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Filter</button>
            <a href="dashboard.php">Reset</a>
        </form>
    </div>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Kategori</th>
            <th>Pengaduan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($semua_aspirasi as $asp): ?>
        <tr>
            <td><?= $asp['tgl_pengaduan'] ?></td>
            <td><?= $asp['nama_siswa'] ?></td>
            <td><?= $asp['kelas'] ?></td>
            <td><?= $asp['ket_kategori'] ?></td>
            <td><?= $asp['ket'] ?></td>
            <td class="<?= $asp['status'] ?>"><?= $asp['status'] ?></td>
            <td><a href="detail-aspirasi.php?id=<?= $asp['id_aspirasi'] ?>">Kelola</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>