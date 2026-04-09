<?php
// Fungsi Koneksi Database
function koneksi() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "pengaduan_sarana_sekolah";

    $conn = mysqli_connect($host, $user, $pass, $db);
    if (!$conn) die("Koneksi Gagal: ". mysqli_connect_error());
    return $conn;
}
?>