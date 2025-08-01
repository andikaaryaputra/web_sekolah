<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$pesan = "";

// Proses simpan berita
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $isi   = trim($_POST['isi']);
    $tanggal = date('Y-m-d');
    $id_admin = $_SESSION['admin_id'];
    $gambar = '';

    // Validasi input kosong
    if ($judul == "" || $isi == "") {
        $pesan = '<div class="alert alert-danger">Judul dan isi tidak boleh kosong!</div>';
    } else {
        // Proses upload gambar
        if (isset($_FILES['gambar']) && $_FILES['gambar']['name'] != '') {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $nama_file = uniqid() . '.' . $ext;
            $upload_path = '../assets/img/' . $nama_file;
            move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path);
            $gambar = $nama_file;
        }

        $content=mysqli_real_escape_string($conn, $isi);
        // Simpan ke database
        $query = mysqli_query($conn, "INSERT INTO berita (judul, isi, tanggal, id_admin, gambar)
                                      VALUES ('$judul', '$content', '$tanggal', '$id_admin', '$gambar')");
        if ($query) {
            header("Location: berita.php");
            exit;
        } else {
            $pesan = '<div class="alert alert-danger">Gagal menyimpan berita!</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h3 class="mb-3">Tambah Berita Baru</h3>

        <?= $pesan ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" required>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi Berita</label>
                <textarea class="form-control" id="isi" name="isi" rows="6" required></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="berita.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
