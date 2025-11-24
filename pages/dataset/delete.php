<?php
include '../../config/koneksi.php';

// Ambil ID responden dari URL
$id_responden = $_GET['id'];

// Hapus jawaban responden
$delete_jawaban_query = "DELETE FROM jawaban_penelitian WHERE id_penelitian = $id_responden";
mysqli_query($koneksi, $delete_jawaban_query);

// Hapus data responden
$delete_responden_query = "DELETE FROM data_penelitian WHERE id = $id_responden";
mysqli_query($koneksi, $delete_responden_query);

// Redirect ke halaman index
header("Location: index.php?status=success&message=Data berhasil dihapus!");
exit();
?>
