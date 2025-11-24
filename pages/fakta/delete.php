<?php
include '../../config/koneksi.php'; // Koneksi ke database

// Mendapatkan ID dari URL
$id = $_GET['id'];

// Query untuk menghapus data fakta berdasarkan ID
mysqli_query($koneksi, "DELETE FROM fakta WHERE id='$id'");

// Redirect kembali ke halaman index.php dengan pesan sukses
header("location:index.php?alert=hapus");
?>
