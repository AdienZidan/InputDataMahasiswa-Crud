Projek ini merupakan aplikasi sederhana untuk melakukan CRUD (Create, Read, Update, Delete) data mahasiswa.
Dibuat menggunakan PHP Native, MySQL, dan Bootstrap untuk tampilan.

Aplikasi ini memiliki fitur login, register, dan manajemen data mahasiswa.

------Fitur Utama-------

Login & Register User

Tambah Data Mahasiswa

Edit Data Mahasiswa

Hapus Data Mahasiswa

Tampilan Daftar Mahasiswa

Validasi sederhana

Logout

---Struktur Folder---
/Mahasiswa
│── assets/         # CSS, JS, gambar
│── index.php       # Halaman utama (daftar mahasiswa)
│── tambah.php      # Halaman tambah data
│── edit.php        # Halaman edit data
│── hapus.php       # Proses hapus data
│── login.php       # Halaman login
│── logout.php      # Halaman logout
│── register.php    # Halaman registrasi
│── config.php      # Koneksi database (jika ada)
│── README.md

---Cara Install / Menjalankan---

1. Clone repository
git clone https://github.com/AdienZidan/InputDataMahasiswa-Crud.git

2. Pindahkan ke htdocs (jika belum)

Jika menggunakan XAMPP:

C:/xampp/htdocs/InputDataMahasiswa-Crud

3. Import database

Buka phpMyAdmin

Buat database bernama:

kampus


Import file SQL (buat sendiri dari database kamu, atau tambahkan ke repo nanti)

4. Konfigurasi koneksi database

Pada file config.php (sesuaikan):

<?php
$koneksi = mysqli_connect("localhost", "root", "", "kampus");
?>

5. Jalankan aplikasi

Buka browser: 
http://localhost/InputDataMahasiswa-Crud
