<?php
include '../../config/koneksi.php'; // Menghubungkan ke database

// Mendapatkan ID dari URL
$id = $_GET['id'];

// Query untuk menghapus data jurusan berdasarkan ID
mysqli_query($koneksi, "DELETE FROM jurusan WHERE id='$id'");

// Redirect kembali ke halaman index.php dengan pesan sukses
header("location:index.php?alert=hapus");
?>
