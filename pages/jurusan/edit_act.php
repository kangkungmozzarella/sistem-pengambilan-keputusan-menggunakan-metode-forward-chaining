<?php
include '../../config/koneksi.php';

$id = $_POST['id'];
$kode_jurusan = $_POST['kode_jurusan'];
$nama_jurusan = $_POST['nama_jurusan'];

// Query untuk update data jurusan
$sql = "UPDATE jurusan SET kode_jurusan = '$kode_jurusan', nama_jurusan = '$nama_jurusan' WHERE id = '$id'";
if (mysqli_query($koneksi, $sql)) {
    echo "<script>
        alert('Data berhasil diupdate');
        window.location='index.php';
    </script>";
} else {
    echo "<script>
        alert('Data gagal diupdate');
        window.history.back();
    </script>";
}
?>
