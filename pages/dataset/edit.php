<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="../dashboard/">Dashboard</a>
                </li>
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="../dataset/">Dataset</a>
                </li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Edit Dataset</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Edit Dataset</h6>
        </nav>
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Dataset</h4>
                    <p class="card-description">Silahkan edit data responden</p>

                    <?php
                    include '../../config/koneksi.php';

                    // Ambil ID Responden
                    $id_responden = $_GET['id'];
                    // Query untuk mendapatkan data responden
                    $responden_query = mysqli_query($koneksi, "SELECT * FROM data_penelitian WHERE id = $id_responden");
                    $responden = mysqli_fetch_array($responden_query);

                    // Query untuk mendapatkan jawaban fakta
                    $jawaban_query = mysqli_query($koneksi, "SELECT * FROM jawaban_penelitian WHERE id_penelitian = $id_responden");
                    $jawaban = [];
                    while ($row = mysqli_fetch_array($jawaban_query)) {
                        $jawaban[$row['kode_fakta']] = $row['jawaban'];
                    }
                    ?>

                    <form action="edit_act.php" method="POST">
                        <!-- Input ID Responden (Hidden) -->
                        <input type="hidden" name="id" value="<?= $responden['id'] ?>">

                        <!-- Input Nama Responden -->
                        <div class="my-3">
                            <div class="input-group input-group-outline">
                                <input type="text" name="nama_responden" class="form-control" value="<?= $responden['nama_responden'] ?>" required>
                            </div>
                        </div>

                        <!-- Input Jawaban Fakta -->
                        <?php
                        $fakta_query = mysqli_query($koneksi, "SELECT * FROM fakta");
                        while ($fakta = mysqli_fetch_array($fakta_query)) {
                        ?>
                            <div class="my-3">
                                <div class="input-group input-group-outline">
                                    <select name="jawaban[<?= $fakta['kode_fakta'] ?>]" class="form-control" required>
                                        <option value="Ya" <?= (isset($jawaban[$fakta['kode_fakta']]) && $jawaban[$fakta['kode_fakta']] == 'Ya') ? 'selected' : '' ?>>Ya</option>
                                        <option value="Tidak" <?= (isset($jawaban[$fakta['kode_fakta']]) && $jawaban[$fakta['kode_fakta']] == 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                                    </select>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- Buttons -->
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="index.php" class="btn btn-danger">Cancel</a>
                    </form>
                </div> <!-- End of card-body -->
            </div> <!-- End of card -->
        </div> <!-- End of col-lg-12 -->
    </div> <!-- End of container-fluid -->
</main>
<?php include '../layout/footers.php'; ?>
