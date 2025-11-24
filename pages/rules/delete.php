<?php
include '../../config/koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM rules WHERE id = $id";
if (mysqli_query($koneksi, $query)) {
   header("Location: index.php?success=Rule berhasil dihapus");
} else {
   header("Location: index.php?error=Gagal menghapus rule: " . mysqli_error($koneksi));
}
?>