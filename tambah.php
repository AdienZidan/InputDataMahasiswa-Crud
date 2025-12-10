<?php
include "config.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $email = $_POST['email'];

    $query = mysqli_query($koneksi, 
        "INSERT INTO mahasiswa (nama, jurusan, email)
         VALUES ('$nama', '$jurusan', '$email')"
    );

    if ($query) {
        echo "<script>
            alert('Data berhasil ditambahkan!');
            window.location='index.php';
        </script>";
    } else {
        echo "Error : " . mysqli_error($koneksi);
    }
}
?>


<!DOCTYPE html>
<html>
<head><title>Tambah Data</title></head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto p-4">
        <h4 class="mb-4">Tambah Data Mahasiswa</h4>

        <form method="POST">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jurusan</label>
                <input type="text" name="jurusan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
