<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>
<?php
include '../../config/session_check.php';
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
   <div class="container-fluid">
       <nav aria-label="breadcrumb" class="mt-3">
           <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
               <li class="breadcrumb-item text-sm">
                   <a class="opacity-5 text-dark" href="../dashboard/">Dashboard</a>
               </li>
               <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Data Rules</li>
           </ol>
           <h6 class="font-weight-bolder mb-0">Data Rules</h6>
       </nav>

       <div class="col-lg-12 grid-margin stretch-card">
           <div class="card">
               <div class="card-body">
                   <h4 class="card-title">Data Rules</h4>
                   <div class="d-flex justify-content-between align-items-center mb-3">
                       <a href="add.php" class="btn btn-primary">Tambah Rule</a>
                   </div>
                   <div class="table-responsive">
                       <table class="table table-striped table-hover table-bordered align-middle text-center">
                           <thead>
                               <tr>
                                   <th>No</th>
                                   <th>Kode Rule</th>
                                   <th>IF (Fakta)</th>
                                   <th>THEN (Jurusan)</th>
                                   <th>Bobot</th>
                                   <th>Action</th>
                               </tr>
                           </thead>
                           <tbody>
                               <?php
                               include '../../config/koneksi.php';
                               $no = 1;
                               $query = mysqli_query($koneksi, "SELECT r.*, f.deskripsi_fakta, j.nama_jurusan 
         FROM rules r
         JOIN fakta f ON r.kode_fakta = f.kode_fakta
         JOIN jurusan j ON r.kode_jurusan = j.kode_jurusan
         ORDER BY CAST(SUBSTRING(r.kode_rule, 2) AS UNSIGNED) ASC");
                               while ($data = mysqli_fetch_array($query)) {
                                   echo "<tr>";
                                   echo "<td>" . $no++ . "</td>";
                                   echo "<td>" . $data['kode_rule'] . "</td>";
                                   echo "<td>" . $data['deskripsi_fakta'] . "</td>";
                                   echo "<td>" . $data['nama_jurusan'] . "</td>";
                                   echo "<td>" . $data['bobot'] . "</td>";
                                   echo "<td>
                                           <a href='edit.php?id=" . $data['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                           <a onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")' 
                                              href='delete.php?id=" . $data['id'] . "' class='btn btn-danger btn-sm'>Hapus</a>
                                         </td>";
                                   echo "</tr>";
                               }
                               ?>
                           </tbody>
                       </table>
                   </div>
               </div>
           </div>
       </div>
   </div>
</main>

<?php include '../layout/footers.php'; ?>