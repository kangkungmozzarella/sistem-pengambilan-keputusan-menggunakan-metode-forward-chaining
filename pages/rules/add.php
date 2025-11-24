<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>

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
               <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Tambah Rule</li>
           </ol>
           <h6 class="font-weight-bolder mb-0">Tambah Rule</h6>
       </nav>
       <div class="col-lg-12 grid-margin stretch-card">
           <div class="card">
               <div class="card-body">
                   <h4 class="card-title">Tambah Data Rule</h4>
                   <p class="card-description">Silahkan Masukkan Data Rule</p>
                   <form action="add_act.php" method="POST">
                       <div class="input-group input-group-outline my-3">
                           <input type="text" name="kode_rule" class="form-control" placeholder="Kode Rule (R1, R2, dst)" required>
                       </div>

                       <div class="input-group input-group-outline my-3">
                           <select name="kode_fakta" class="form-control" required>
                               <option value="">Pilih Fakta</option>
                               <?php
                               include '../../config/koneksi.php';
                               $query = mysqli_query($koneksi, "SELECT * FROM fakta ORDER BY CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED) ASC");
                               while($data = mysqli_fetch_array($query)) {
                                   echo "<option value='".$data['kode_fakta']."'>".$data['kode_fakta']." - ".$data['deskripsi_fakta']."</option>";
                               }
                               ?>
                           </select>
                       </div>

                       <div class="input-group input-group-outline my-3">
                           <select name="kode_jurusan" class="form-control" required>
                               <option value="">Pilih Jurusan</option>
                               <?php
                               $query = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY CAST(SUBSTRING(kode_jurusan, 2) AS UNSIGNED) ASC");
                               while($data = mysqli_fetch_array($query)) {
                                   echo "<option value='".$data['kode_jurusan']."'>".$data['kode_jurusan']." - ".$data['nama_jurusan']."</option>";
                               }
                               ?>
                           </select>
                       </div>

                       <div class="input-group input-group-outline my-3">
                           <input type="number" name="bobot" class="form-control" placeholder="Bobot (0.1 - 1.0)" step="0.1" min="0" max="1" required>
                       </div>

                       <button type="submit" class="btn btn-primary">Submit</button>
                       <a href="index.php" class="btn btn-danger">Cancel</a>
                   </form>
               </div>
           </div>
       </div>
   </div>
</main>
<?php include '../layout/footers.php'; ?>