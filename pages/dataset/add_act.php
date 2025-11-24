<?php
include '../../config/koneksi.php';

// Ambil data responden
$nama_responden = $_POST['nama_responden'];
$jawaban = $_POST['jawaban'];

// Simpan data responden ke tabel data_penelitian
mysqli_query($koneksi, "INSERT INTO data_penelitian (nama_responden) VALUES ('$nama_responden')");
$id_penelitian = mysqli_insert_id($koneksi);

// Simpan jawaban ke tabel jawaban_penelitian
foreach ($jawaban as $kode_fakta => $jawab) {
    mysqli_query($koneksi, "INSERT INTO jawaban_penelitian (id_penelitian, kode_fakta, jawaban) VALUES ('$id_penelitian', '$kode_fakta', '$jawab')");
}

// Redirect ke halaman index
header("location:index.php?alert=tambah");
?>
