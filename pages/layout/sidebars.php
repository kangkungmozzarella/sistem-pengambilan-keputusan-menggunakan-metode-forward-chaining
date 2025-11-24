<?php include '../../config/config.php'; ?>
<?php include '../../config/koneksi.php'; ?>
<?php
include '../../config/session_check.php';
?>

<?php
// Mendapatkan path dari URL tanpa query string
$current_page = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ".php");
?>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-gradient-dark" id="sidenav-main">
   <div class="sidenav-header">
       <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
       <a class="navbar-brand m-0">
           <img src="../../assets/img/decision-making.png" class="navbar-brand-img h-100" alt="logo">
           <span class="ms-1 font-weight-bold text-white">SPK Forward Chaining</span>
       </a>
   </div>
   <hr class="horizontal light mt-0 mb-2">
   <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
       <ul class="navbar-nav">
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'dashboard' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>dashboard">
                   <i class="material-icons opacity-10">dashboard</i>
                   <span class="nav-link-text ms-1">Dashboard</span>
               </a>
           </li>

           <li class="nav-item mt-3">
               <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">PENGOLAHAN DATA</h6>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'jurusan' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>jurusan">
                   <i class="material-icons opacity-10">school</i>
                   <span class="nav-link-text ms-1">Data Jurusan</span>
               </a>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'fakta' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>fakta">
                   <i class="material-icons opacity-10">fact_check</i>
                   <span class="nav-link-text ms-1">Data Fakta</span>
               </a>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'rules' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>rules">
                   <i class="material-icons opacity-10">rule</i>
                   <span class="nav-link-text ms-1">Data Rules</span>
               </a>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'dataset' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>dataset">
                   <i class="material-icons opacity-10">dataset</i>
                   <span class="nav-link-text ms-1">Data Penelitian</span>
               </a>
           </li>

           <li class="nav-item mt-3">
               <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">IMPLEMENTASI FC</h6>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'algoritma' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>algoritma">
                   <i class="material-icons opacity-10">psychology</i>
                   <span class="nav-link-text ms-1">Proses SPK FC</span>
               </a>
           </li>

           <li class="nav-item mt-3">
               <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">KONFIGURASI</h6>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white <?= $current_page == 'users' ? 'active bg-gradient-primary' : '' ?>" href="<?= $base_url ?>users">
                   <i class="material-icons opacity-10">person</i>
                   <span class="nav-link-text ms-1">Data Pengguna</span>
               </a>
           </li>
           <li class="nav-item">
               <a class="nav-link text-white" href="<?= $base_url ?>auth">
                   <i class="material-icons opacity-10">logout</i>
                   <span class="nav-link-text ms-1">Keluar</span>
               </a>
           </li>
       </ul>
   </div>
</aside>