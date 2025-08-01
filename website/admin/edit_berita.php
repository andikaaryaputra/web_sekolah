<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM berita WHERE id=$id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Berita tidak ditemukan!";
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = $_POST['tanggal'];
    $gambar_lama = $_POST['gambar_lama'];
    $gambar = $gambar_lama;

    if ($_FILES['gambar']['name']) {
        if (!empty($gambar_lama) && file_exists("../assets/img/$gambar_lama")) {
            unlink("../assets/img/$gambar_lama");
        }

        $gambar = time() . '-' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../assets/img/' . $gambar);
    }

    if ($judul == "" || $isi == "") {
        $pesan = '<div class="alert alert-danger">Judul dan isi tidak boleh kosong!</div>';
    } else {
        mysqli_query($conn, "UPDATE berita SET judul='$judul', isi='$isi', gambar='$gambar', tanggal='$tanggal' WHERE id=$id");
        header("Location: berita.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h3 class="mb-3">Edit Berita</h3>
        <?= $pesan ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Isi Berita</label>
                <textarea class="form-control" id="isi" name="isi" rows="6" required><?= htmlspecialchars($data['isi']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>
                <?php if (!empty($data['gambar'])): ?>
                    <img src="../assets/img/<?= $data['gambar'] ?>" width="200" class="img-thumbnail mb-2"><br>
                <?php else: ?>
                    <em class="text-muted">Tidak ada gambar</em><br>
                <?php endif; ?>
                <input type="file" name="gambar" class="form-control mt-2">
            </div>

            <input type="hidden" name="gambar_lama" value="<?= $data['gambar'] ?>">
            <input type="hidden" name="tanggal" value="<?= $data['tanggal'] ?>">

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="berita.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>
