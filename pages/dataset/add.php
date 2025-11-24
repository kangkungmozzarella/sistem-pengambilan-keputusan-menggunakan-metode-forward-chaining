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
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Tambah Dataset</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Tambah Dataset</h6>
        </nav>
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Tambah Dataset</h4>
                    <p class="card-description">Silahkan masukkan data untuk dataset baru</p>
                    <form action="add_act.php" method="POST">
                        <!-- Input Nama Responden -->
                        <div class="my-3">
                            <div class="input-group input-group-outline">
                                <input type="text" name="nama_responden" class="form-control" placeholder="Nama Responden" required>
                            </div>
                        </div>

                        <!-- Input Jawaban Fakta -->
                        <?php
                        include '../../config/koneksi.php';
                        $fakta_query = mysqli_query($koneksi, "SELECT * FROM fakta");
                        while ($fakta = mysqli_fetch_array($fakta_query)) {
                        ?>
                            <div class="my-3">
                                <div class="input-group input-group-outline">
                                    <select name="jawaban[<?= $fakta['kode_fakta'] ?>]" class="form-control" required>
                                        <option value="" disabled selected><?= $fakta['kode_fakta'] ?> - <?= $fakta['deskripsi_fakta'] ?></option>
                                        <option value="Ya">Ya</option>
                                        <option value="Tidak">Tidak</option>
                                    </select>
                                </div>
                            </div>
                        <?php } ?>

                        <!-- Buttons -->
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="index.php" class="btn btn-danger">Cancel</a>
                    </form>
                </div> <!-- End of card-body -->
            </div> <!-- End of card -->
        </div> <!-- End of col-lg-12 -->
    </div> <!-- End of container-fluid -->
</main>
<?php include '../layout/footers.php'; ?>
