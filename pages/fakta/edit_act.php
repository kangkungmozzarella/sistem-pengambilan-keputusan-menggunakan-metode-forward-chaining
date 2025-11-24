<?php
include '../../config/koneksi.php'; // Koneksi ke database

// Ambil data dari form
$id = $_POST['id'];
$kode_fakta = $_POST['kode_fakta'];
$deskripsi_fakta = $_POST['deskripsi_fakta'];

// Query untuk memperbarui data di tabel fakta
$sql = "UPDATE fakta SET kode_fakta = '$kode_fakta', deskripsi_fakta = '$deskripsi_fakta' WHERE id = '$id'";

if (mysqli_query($koneksi, $sql)) {
    // Redirect ke index.php dengan pesan sukses
    echo "<script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>";
} else {
    // Pesan error jika gagal
    echo "<script>
        alert('Data gagal diupdate');
        window.history.back();
    </script>";
}
?>
