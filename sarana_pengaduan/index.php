<?php require_once 'fungsi/helper.php'; 
$kategori = getKategori();
$pesan = "";

// Proses Submit Form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pesan = tambahAspirasi($_POST) 
    ? "<div class='sukses'>✅ Pengaduan berhasil dikirim! Catat NIS anda untuk cek status</div>"
    : "<div class='error'>❌ Gagal mengirim pengaduan</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pengaduan Sarana Sekolah</title>
    <style>
        body { max-width:700px; margin:20px auto; font-family:Arial; }
        .form-group { margin:15px 0; }
        input, select, textarea { width:100%; padding:8px; box-sizing:border-box; }
        button { background:#2196F3; color:white; padding:10px; border:none; cursor:pointer; }
        .sukses { background:#d4edda; color:#155724; padding:10px; border-radius:4px; }
        .error { background:#f8d7da; color:#721c24; padding:10px; border-radius:4px; }
        .nav { text-align:right; margin-bottom:20px; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="cek-status.php">🔍 Cek Status Pengaduan</a> | <a href="admin/login.php">👤 Login Admin</a>
    </div>

    <h1>Form Pengaduan Sarana Sekolah</h1>
    <?= $pesan ?>

    <form method="POST">
        <div class="form-group">
            <label>NIS</label>
            <input type="number" name="nis" required placeholder="Nomor Induk Siswa">
        </div>
        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama_siswa" required>
        </div>
        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" required placeholder="Contoh: XII RPL 1">
        </div>
        <div class="form-group">
            <label>Kategori Pengaduan</label>
            <select name="id_kategori" required>
                <option value="">Pilih Kategori</option>
                <?php foreach($kategori as $kat): ?>
                <option value="<?= $kat['id_kategori'] ?>"><?= $kat['ket_kategori'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" required placeholder="Contoh: Kelas 12A, Lapangan">
        </div>
        <div class="form-group">
            <label>Isi Pengaduan</label>
            <textarea name="ket" rows="5" required placeholder="Jelaskan pengaduan anda"></textarea>
        </div>
        <button type="submit">Kirim Pengaduan</button>
    </form>
</body>
</html>