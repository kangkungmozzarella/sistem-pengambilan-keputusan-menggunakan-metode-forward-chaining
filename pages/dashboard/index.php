<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>
<?php
include '../../config/session_check.php';
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
   <!-- Navbar -->
   <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur">
       <div class="container-fluid py-1 px-3">
           <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                   <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Beranda</a></li>
                   <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Dashboard</li>
               </ol>
               <h6 class="font-weight-bolder mb-0">Dashboard</h6>
           </nav>
       </div>
   </nav>

   <div class="container-fluid py-4">
       <!-- Card Statistik -->
       <div class="row mb-5">
           <!-- Card Total Pengguna -->
           <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
               <div class="card">
                   <div class="card-header p-3 pt-2">
                       <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                           <i class="material-icons opacity-10">person</i>
                       </div>
                       <div class="text-end pt-1">
                           <p class="text-sm mb-0 text-capitalize">Total Pengguna</p>
                           <h4 class="mb-0">
                               <?php
                               $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_user");
                               $data = mysqli_fetch_assoc($result);
                               echo $data['total'];
                               ?>
                           </h4>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Card Total Jurusan -->
           <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
               <div class="card">
                   <div class="card-header p-3 pt-2">
                       <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                           <i class="material-icons opacity-10">school</i>
                       </div>
                       <div class="text-end pt-1">
                           <p class="text-sm mb-0 text-capitalize">Total Jurusan</p>
                           <h4 class="mb-0">
                               <?php
                               $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jurusan");
                               $data = mysqli_fetch_assoc($result);
                               echo $data['total'];
                               ?>
                           </h4>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Card Total Fakta -->
           <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
               <div class="card">
                   <div class="card-header p-3 pt-2">
                       <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                           <i class="material-icons opacity-10">fact_check</i>
                       </div>
                       <div class="text-end pt-1">
                           <p class="text-sm mb-0 text-capitalize">Total Fakta</p>
                           <h4 class="mb-0">
                               <?php
                               $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM fakta");
                               $data = mysqli_fetch_assoc($result);
                               echo $data['total'];
                               ?>
                           </h4>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Card Total Rules -->
           <div class="col-xl-3 col-sm-6">
               <div class="card">
                   <div class="card-header p-3 pt-2">
                       <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                           <i class="material-icons opacity-10">rule</i>
                       </div>
                       <div class="text-end pt-1">
                           <p class="text-sm mb-0 text-capitalize">Total Rules</p>
                           <h4 class="mb-0">
                               <?php
                               $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM rules");
                               $data = mysqli_fetch_assoc($result);
                               echo $data['total'];
                               ?>
                           </h4>
                       </div>
                   </div>
               </div>
           </div>
       </div>

       <!-- Card Informasi -->
       <div class="row mt-5">
           <div class="col-12">
               <div class="card">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                       <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                           <h6 class="text-white text-capitalize ps-3">Tentang Website</h6>
                       </div>
                   </div>
                   <div class="card-body p-4">
                       <h5>Sistem Pendukung Keputusan Pemilihan Jurusan dengan Metode Forward Chaining</h5>
                       <p>Website ini dibangun dengan tujuan untuk membantu calon mahasiswa dalam menentukan jurusan kuliah yang sesuai dengan minat dan kemampuan mereka. Menggunakan metode Forward Chaining, sistem ini akan menganalisis jawaban dari serangkaian pertanyaan untuk memberikan rekomendasi jurusan yang paling sesuai.</p>
                       
                       <h6>Cara Kerja Sistem:</h6>
                       <ol>
                           <li>Sistem akan memberikan serangkaian pertanyaan tentang minat, bakat, dan kemampuan</li>
                           <li>Jawaban pengguna akan dianalisis menggunakan metode Forward Chaining</li>
                           <li>Sistem akan memproses data berdasarkan basis aturan (rules) yang telah ditentukan</li>
                           <li>Hasil akhir berupa rekomendasi jurusan yang paling sesuai dengan profil pengguna</li>
                       </ol>

                       <h6>Manfaat:</h6>
                       <ul>
                           <li>Membantu calon mahasiswa membuat keputusan yang lebih tepat dalam pemilihan jurusan</li>
                           <li>Memberikan rekomendasi berdasarkan analisis objektif</li>
                           <li>Menghemat waktu dalam proses pengambilan keputusan</li>
                           <li>Mengurangi risiko salah pilih jurusan</li>
                       </ul>
                   </div>
               </div>
           </div>
       </div>
   </div>
</main>

<?php include '../layout/footers.php'; ?>