<?php
require_once __DIR__ . '/../config/database.php';

// 1. Ambil Semua Kategori (return array)
function getKategori() {
    $conn = koneksi();
    $result = mysqli_query($conn, "SELECT * FROM kategori");
    $kategori = [];
    while($row = mysqli_fetch_assoc($result)) $kategori[] = $row;
    return $kategori;
}

// 2. Tambah Pengaduan Siswa
function tambahAspirasi($data) {
    $conn = koneksi();
    $nis = mysqli_real_escape_string($conn, $data['nis']);
    $nama = mysqli_real_escape_string($conn, $data['nama_siswa']);
    $kelas = mysqli_real_escape_string($conn, $data['kelas']);
    $id_kategori = $data['id_kategori'];
    $lokasi = mysqli_real_escape_string($conn, $data['lokasi']);
    $ket = mysqli_real_escape_string($conn, $data['ket']);
    $tgl = date('Y-m-d');

    // Jika NIS belum terdaftar, tambahkan ke tabel siswa
    if (mysqli_num_rows(mysqli_query($conn, "SELECT nis FROM siswa WHERE nis = '$nis'")) == 0) {
        mysqli_query($conn, "INSERT INTO siswa VALUES ('$nis', '$nama', '$kelas')");
    }

    // Insert Pengaduan
    $sql = "INSERT INTO aspirasi (tgl_pengaduan, nis, id_kategori, lokasi, ket) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siiss", $tgl, $nis, $id_kategori, $lokasi, $ket);
    return mysqli_stmt_execute($stmt);
}

// 3. Cek Status Pengaduan Siswa
function cekStatusAspirasi($nis) {
    $conn = koneksi();
    $sql = "SELECT a.tgl_pengaduan, k.ket_kategori, a.lokasi, a.ket, a.status, a.feedback 
            FROM aspirasi a JOIN kategori k ON a.id_kategori = k.id_kategori
            WHERE a.nis = ? ORDER BY a.tgl_pengaduan DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $nis);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = [];
    while($row = mysqli_fetch_assoc($result)) $data[] = $row;
    return $data;
}

// 4. Login Admin
function loginAdmin($username, $password) {
    $conn = koneksi();
    $sql = "SELECT * FROM tb_admin WHERE username_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    
    if ($admin && md5($password) === $admin['password_id']) {
        session_start();
        $_SESSION['admin'] = $admin['username_id'];
        return true;
    }
    return false;
}

// 5. Ambil Semua Aspirasi (Admin, bisa di filter)
function getAllAspirasi($filter = []) {
    $conn = koneksi();
    $sql = "SELECT a.*, s.nama_siswa, s.kelas, k.ket_kategori 
            FROM aspirasi a JOIN siswa s ON a.nis = s.nis JOIN kategori k ON a.id_kategori = k.id_kategori ";
    
    // Filter data (per tanggal / kategori)
    if (!empty($filter)) {
        $sql .= " WHERE ";
        $cond = [];
        if (isset($filter['tanggal'])) $cond[] = "a.tgl_pengaduan = '".$filter['tanggal']."'";
        if (isset($filter['kategori'])) $cond[] = "a.id_kategori = '".$filter['kategori']."'";
        $sql .= implode(" AND ", $cond);
    }
    $sql .= " ORDER BY a.tgl_pengaduan DESC";

    $result = mysqli_query($conn, $sql);
    $data = [];
    while($row = mysqli_fetch_assoc($result)) $data[] = $row;
    return $data;
}

// 6. Update Status & Feedback (Admin)
function updateAspirasi($id, $status, $feedback) {
    $conn = koneksi();
    $sql = "UPDATE aspirasi SET status = ?, feedback = ? WHERE id_aspirasi = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $feedback, $id);
    return mysqli_stmt_execute($stmt);
}
?>