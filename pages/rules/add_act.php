```php
<?php
include '../../config/koneksi.php';

$kode_rule = $_POST['kode_rule'];
$kode_fakta = $_POST['kode_fakta'];
$kode_jurusan = $_POST['kode_jurusan']; 
$bobot = $_POST['bobot'];

$query = "INSERT INTO rules (kode_rule, kode_fakta, kode_jurusan, bobot) 
          VALUES ('$kode_rule', '$kode_fakta', '$kode_jurusan', '$bobot')";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?success=Rule berhasil ditambahkan");
} else {
    header("Location: add.php?error=Gagal menambahkan rule");
}
?>
```