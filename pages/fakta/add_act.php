<?php
include '../../config/koneksi.php'; // Koneksi ke database

// Ambil data dari form
$kode_fakta = $_POST['kode_fakta'];
$deskripsi_fakta = $_POST['deskripsi_fakta'];

// Query untuk menambahkan data ke tabel fakta
$sql = "INSERT INTO fakta (kode_fakta, deskripsi_fakta) VALUES ('$kode_fakta', '$deskripsi_fakta')";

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
