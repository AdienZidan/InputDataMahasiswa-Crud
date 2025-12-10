<?php
session_start();
include "config.php";

// Search
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];

    $query = mysqli_query($koneksi,
        "SELECT * FROM mahasiswa
         WHERE nama LIKE '%$keyword%'
         OR jurusan LIKE '%$keyword%'
         OR email LIKE '%$keyword%'"
    );

} else {
    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Mahasiswa</h3>
        <div>
            <strong><?= $_SESSION['nama']; ?></strong> |
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>

    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Data</a>

    <div class="card shadow">
        <div class="card-body">
            
            <form method="GET" style="margin-bottom:15px;">
    <input type="text" name="keyword" 
           placeholder="Cari Data" 
           value="<?php if(isset($_GET['keyword'])) echo $_GET['keyword']; ?>">

    <button type="submit">Cari</button>
    <a href="index.php">
        <button type="button">Reset</button>
    </a>
</form>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Email</th>
                        <th width="180px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['jurusan']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
