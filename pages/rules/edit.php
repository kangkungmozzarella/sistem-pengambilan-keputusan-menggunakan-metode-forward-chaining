```php
<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>
<?php 
include '../../config/koneksi.php';
$id = $_GET['id'];
$query = "SELECT * FROM rules WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$rule = mysqli_fetch_array($result);
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <div class="container-fluid">
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="../dashboard/">Dashboard</a>
                </li>
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="../rules/">Data Rules</a>
                </li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Edit Rule</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Edit Rule</h6>
        </nav>
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Data Rule</h4>
                    <form action="edit_act.php" method="POST">
                        <input type="hidden" name="id" value="<?= $rule['id'] ?>">

                        <div class="input-group input-group-outline my-3">
                            <input type="text" name="kode_rule" class="form-control" value="<?= $rule['kode_rule'] ?>" required>
                        </div>

                        <div class="input-group input-group-outline my-3">
                            <select name="kode_fakta" class="form-control" required>
                                <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM fakta ORDER BY CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED) ASC");
                                while($data = mysqli_fetch_array($query)) {
                                    $selected = ($data['kode_fakta'] == $rule['kode_fakta']) ? 'selected' : '';
                                    echo "<option value='".$data['kode_fakta']."' ".$selected.">".$data['kode_fakta']." - ".$data['deskripsi_fakta']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="input-group input-group-outline my-3">
                            <select name="kode_jurusan" class="form-control" required>
                                <?php
                                $query = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY CAST(SUBSTRING(kode_jurusan, 2) AS UNSIGNED) ASC");
                                while($data = mysqli_fetch_array($query)) {
                                    $selected = ($data['kode_jurusan'] == $rule['kode_jurusan']) ? 'selected' : '';
                                    echo "<option value='".$data['kode_jurusan']."' ".$selected.">".$data['kode_jurusan']." - ".$data['nama_jurusan']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="input-group input-group-outline my-3">
                            <input type="number" name="bobot" class="form-control" value="<?= $rule['bobot'] ?>" step="0.1" min="0" max="1" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="index.php" class="btn btn-danger">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include '../layout/footers.php'; ?>
```