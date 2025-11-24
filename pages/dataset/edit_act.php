<?php
include '../../config/koneksi.php';

// Ambil data dari form
$id_responden = $_POST['id'];
$nama_responden = $_POST['nama_responden'];
$jawaban = $_POST['jawaban'];

// Update nama responden
$update_responden_query = "UPDATE data_penelitian SET nama_responden = '$nama_responden' WHERE id = $id_responden";
mysqli_query($koneksi, $update_responden_query);

// Hapus jawaban sebelumnya
$delete_jawaban_query = "DELETE FROM jawaban_penelitian WHERE id_penelitian = $id_responden";
mysqli_query($koneksi, $delete_jawaban_query);

// Insert jawaban baru
foreach ($jawaban as $kode_fakta => $jawab) {
    $insert_jawaban_query = "INSERT INTO jawaban_penelitian (id_penelitian, kode_fakta, jawaban) VALUES ($id_responden, '$kode_fakta', '$jawab')";
    mysqli_query($koneksi, $insert_jawaban_query);
}

// Redirect ke halaman index
header("Location: index.php?status=success&message=Data berhasil diperbarui!");
exit();
?>
