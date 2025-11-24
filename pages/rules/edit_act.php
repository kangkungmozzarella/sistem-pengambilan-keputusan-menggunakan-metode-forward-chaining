```php
<?php
include '../../config/koneksi.php';

$id = $_POST['id'];
$kode_rule = $_POST['kode_rule'];
$kode_fakta = $_POST['kode_fakta'];
$kode_jurusan = $_POST['kode_jurusan'];
$bobot = $_POST['bobot'];

$query = "UPDATE rules SET 
          kode_rule = '$kode_rule',
          kode_fakta = '$kode_fakta',
          kode_jurusan = '$kode_jurusan',
          bobot = '$bobot'
          WHERE id = $id";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?success=Rule berhasil diperbarui");
} else {
    header("Location: edit.php?id=$id&error=Gagal memperbarui rule: " . mysqli_error($koneksi));
}
?>
```