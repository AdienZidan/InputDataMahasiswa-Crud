<?php
include 'config.php';

$id = $_GET['id'];

$hapus = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");

if ($hapus) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($koneksi);
}
?>
