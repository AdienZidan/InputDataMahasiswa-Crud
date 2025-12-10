<?php
include 'config.php';

$id = $_GET['id'];

// Ambil data lama
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    die("Data tidak ditemukan");
}

// Proses update
if (isset($_POST['update'])) {
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $email   = $_POST['email'];

    $update = mysqli_query($koneksi, "UPDATE mahasiswa SET 
        nama='$nama', 
        jurusan='$jurusan', 
        email='$email' 
        WHERE id='$id'
    ");

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal update data</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit</title></head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto p-4">
        <h4 class="mb-4">Edit Data Mahasiswa</h4>

        <form method="POST">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= $row['nama']; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jurusan</label>
                <input type="text" name="jurusan" value="<?= $row['jurusan']; ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?= $row['email']; ?>" class="form-control" required>
            </div>

            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
