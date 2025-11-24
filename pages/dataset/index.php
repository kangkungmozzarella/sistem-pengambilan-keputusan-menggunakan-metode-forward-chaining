<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>
<?php
include '../../config/session_check.php';
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                <li class="breadcrumb-item text-sm">
                    <a class="opacity-5 text-dark" href="../dashboard/">Dashboard</a>
                </li>
                <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Data Penelitian</li>
            </ol>
            <h6 class="font-weight-bolder mb-0">Data Penelitian</h6>
        </nav>
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Data Penelitian</h4>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="add.php" class="btn btn-primary">Tambah Responden</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered align-middle text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Responden</th>
                                    <?php
                                    include '../../config/koneksi.php';
                                    // Ambil kode fakta dari tabel fakta dengan sorting berdasarkan angka
                                    $fakta_query = mysqli_query($koneksi, "SELECT kode_fakta FROM fakta ORDER BY CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED) ASC");
                                    while ($fakta = mysqli_fetch_array($fakta_query)) {
                                        echo "<th>" . $fakta['kode_fakta'] . "</th>";
                                    }
                                    ?>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                // Ambil data penelitian
                                $penelitian_query = mysqli_query($koneksi, "SELECT * FROM data_penelitian");
                                while ($penelitian = mysqli_fetch_array($penelitian_query)) {
                                    echo "<tr>";
                                    echo "<td>" . $no++ . "</td>";
                                    echo "<td>" . $penelitian['nama_responden'] . "</td>";

                                    // Ambil jawaban responden untuk setiap fakta
                                    $id_penelitian = $penelitian['id'];
                                    $jawaban_query = mysqli_query($koneksi, "SELECT jp.jawaban 
                                        FROM jawaban_penelitian jp
                                        JOIN fakta f ON jp.kode_fakta = f.kode_fakta
                                        WHERE jp.id_penelitian = '$id_penelitian'
                                        ORDER BY CAST(SUBSTRING(f.kode_fakta, 2) AS UNSIGNED) ASC");
                                    while ($jawaban = mysqli_fetch_array($jawaban_query)) {
                                        echo "<td>" . $jawaban['jawaban'] . "</td>";
                                    }

                                    echo "<td>
                                        <a href='edit.php?id=" . $penelitian['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                        <a onclick='return confirm(\"Apakah Anda ingin menghapus data ini?\")' href='delete.php?id=" . $penelitian['id'] . "' class='btn btn-danger btn-sm'>Hapus</a>
                                    </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- End of card-body -->
            </div> <!-- End of card -->
        </div> <!-- End of col-lg-12 -->
    </div> <!-- End of container-fluid -->
</main>
<?php include '../layout/footers.php'; ?>
