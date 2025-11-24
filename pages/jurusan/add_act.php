<?php
include '../../config/koneksi.php'; // Koneksi ke database

// Ambil data dari form
$kode_jurusan = $_POST['kode_jurusan'];
$nama_jurusan = $_POST['nama_jurusan'];

// Query untuk menambahkan data ke tabel jurusan
$sql = "INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES ('$kode_jurusan', '$nama_jurusan')";

if (mysqli_query($koneksi, $sql)) {
    // Redirect ke index.php dengan pesan sukses
    echo "<script>
        alert('Data berhasil ditambahkan');
        window.location='index.php';
    </script>";
} else {
    // Pesan error jika gagal
    echo "<script>
        alert('Data gagal ditambahkan');
        window.history.back();
    </script>";
}
?>
