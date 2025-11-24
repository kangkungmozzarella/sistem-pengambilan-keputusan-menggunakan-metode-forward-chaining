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
                    <a class="opacity-5 text-dark" href="../fakta/">Data Fakta</a>
                </li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Edit Fakta</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Edit Fakta</h6>
        </nav>
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Edit Data Fakta</h4>
                    <p class="card-description">Silahkan Edit Data Fakta</p>
                    <form action="edit_act.php" method="POST">
                        <?php
                        $id = $_GET['id']; // Mengambil ID dari URL
                        include '../../config/koneksi.php'; // Koneksi ke database
                        
                        // Query untuk mengambil data fakta berdasarkan id
                        $sql = mysqli_query($koneksi, "SELECT * FROM fakta WHERE id = '$id'");
                        $data = mysqli_fetch_array($sql);
                        ?>
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">

                        <!-- Input Kode Fakta -->
                        <div class="input-group input-group-outline my-3">
                            <input type="text" name="kode_fakta" value="<?= $data['kode_fakta'] ?>" class="form-control" id="kode_fakta" placeholder="Kode Fakta" required>
                        </div>

                        <!-- Input Deskripsi Fakta -->
                        <div class="input-group input-group-outline my-3">
                            <textarea name="deskripsi_fakta" class="form-control" id="deskripsi_fakta" placeholder="Deskripsi Fakta" rows="4" required><?= $data['deskripsi_fakta'] ?></textarea>
                        </div>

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
