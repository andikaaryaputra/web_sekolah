<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

// Ambil ID dari parameter URL
$id = $_GET['id'] ?? 0;

// Ambil data berita untuk cek apakah ada gambar yang perlu dihapus
$result = mysqli_query($conn, "SELECT * FROM berita WHERE id = $id");
$berita = mysqli_fetch_assoc($result);

// Hapus gambar dari folder jika ada
if ($berita && $berita['gambar']) {
    $gambar_path = '../assets/img/' . $berita['gambar'];
    if (file_exists($gambar_path)) {
        unlink($gambar_path); // hapus file gambar
    }
}

// Hapus data dari database
$query = mysqli_query($conn, "DELETE FROM berita WHERE id = $id");

// Redirect kembali ke halaman berita
header("Location: berita.php");
exit;
?>
