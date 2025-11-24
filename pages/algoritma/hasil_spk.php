<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>
<?php
include '../../config/session_check.php';
?>
<?php
include '../../config/koneksi.php';

$id_penelitian = $_GET['id'];

// Ambil data responden
$query_responden = mysqli_query($koneksi, "SELECT * FROM data_penelitian WHERE id='$id_penelitian'");
$responden = mysqli_fetch_array($query_responden);

// Ambil semua jawaban "Ya" 
$fakta_ya = array();
$fakta_per_kategori = array(
    'kemampuan' => array(),
    'minat' => array(),
    'prestasi' => array()
);

$query_jawaban = mysqli_query($koneksi, "SELECT kode_fakta FROM jawaban_penelitian WHERE id_penelitian='$id_penelitian' AND jawaban='Ya'");
while($jawaban = mysqli_fetch_array($query_jawaban)) {
    $kode_fakta = $jawaban['kode_fakta'];
    $fakta_ya[] = $kode_fakta;
    
    // Kategorikan fakta
    $fakta_num = intval(substr($kode_fakta, 1));
    if($fakta_num <= 5) {
        $fakta_per_kategori['kemampuan'][] = $kode_fakta;
    } else if($fakta_num <= 10) {
        $fakta_per_kategori['minat'][] = $kode_fakta;
    } else {
        $fakta_per_kategori['prestasi'][] = $kode_fakta;
    }
}

// **VALIDASI: Cek apakah ada jawaban "Ya"**
$ada_rekomendasi = !empty($fakta_ya);
$pesan_error = "";

if (!$ada_rekomendasi) {
    $pesan_error = "Maaf, berdasarkan jawaban kuesioner yang Anda berikan, sistem tidak dapat memberikan rekomendasi jurusan yang sesuai. Hal ini terjadi karena semua jawaban Anda adalah 'Tidak' yang menunjukkan bahwa tidak ada indikator minat, bakat, atau kemampuan yang teridentifikasi. 

Saran:
1. Silakan isi ulang kuesioner dengan mempertimbangkan kembali minat dan kemampuan Anda
2. Konsultasikan dengan konselor akademik untuk mendapatkan panduan yang lebih personal
3. Lakukan self-assessment yang lebih mendalam tentang potensi diri Anda";
}

// Proses Forward Chaining (hanya jika ada fakta Ya)
$rekomendasi = array();
$proses_fc = array();
$total_bobot = 0;
$max_score = 0;
$top_rekomendasi = null;

if ($ada_rekomendasi) {
    foreach($fakta_ya as $fakta) {
        $query_rules = mysqli_query($koneksi, "SELECT r.*, j.nama_jurusan, f.deskripsi_fakta 
                                            FROM rules r
                                            JOIN jurusan j ON r.kode_jurusan = j.kode_jurusan
                                            JOIN fakta f ON r.kode_fakta = f.kode_fakta
                                            WHERE r.kode_fakta='$fakta'");
        
        while($rule = mysqli_fetch_array($query_rules)) {
            $kode_jurusan = $rule['kode_jurusan'];
            if(!isset($rekomendasi[$kode_jurusan])) {
                $rekomendasi[$kode_jurusan] = 0;
            }
            $rekomendasi[$kode_jurusan] += $rule['bobot'];
            $total_bobot += $rule['bobot'];
            
            $proses_fc[] = array(
                'fakta' => $rule['deskripsi_fakta'],
                'jurusan' => $rule['nama_jurusan'],
                'bobot' => $rule['bobot']
            );
        }
    }

    // Sort rekomendasi berdasarkan nilai
    arsort($rekomendasi);

    // Hapus rekomendasi lama
    mysqli_query($koneksi, "DELETE FROM hasil_rekomendasi WHERE id_penelitian='$id_penelitian'");

    // Hitung max_score
    if(!empty($fakta_ya)) {
        // Query untuk mendapatkan total bobot maksimal
        $query_max = mysqli_query($koneksi, "SELECT SUM(bobot) as total FROM rules WHERE kode_fakta IN ('".implode("','", $fakta_ya)."')");
        $max_data = mysqli_fetch_array($query_max);
        $max_score = $max_data['total'];
        
        if($max_score == 0) {
            $max_score = count($fakta_ya); // Fallback jika tidak ada bobot
        }
    }

    // Simpan hasil rekomendasi
    foreach($rekomendasi as $kode_jurusan => $nilai) {
        $confidence = 0;
        if($max_score > 0) {
            $confidence = ($nilai / $max_score) * 100;
        }
        
        $query_simpan = "INSERT INTO hasil_rekomendasi (id_penelitian, kode_jurusan, confidence) 
                        VALUES ('$id_penelitian', '$kode_jurusan', '$confidence')";
        mysqli_query($koneksi, $query_simpan);
    }

    // Ambil jurusan dengan confidence tertinggi
    $query_top = mysqli_query($koneksi, "SELECT hr.*, j.nama_jurusan 
                                       FROM hasil_rekomendasi hr
                                       JOIN jurusan j ON hr.kode_jurusan = j.kode_jurusan
                                       WHERE hr.id_penelitian = '$id_penelitian'
                                       ORDER BY hr.confidence DESC
                                       LIMIT 1");
    $top_rekomendasi = mysqli_fetch_array($query_top);
}
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
   <!-- Navbar -->
   <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur">
       <div class="container-fluid py-1 px-3">
           <nav aria-label="breadcrumb">
               <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
                   <li class="breadcrumb-item text-sm"><a href="../dashboard/">Dashboard</a></li>
                   <li class="breadcrumb-item text-sm"><a href="index.php">Proses SPK FC</a></li>
                   <li class="breadcrumb-item text-sm active" aria-current="page">Hasil Analisis</li>
               </ol>
               <h6 class="font-weight-bolder mb-0">Hasil Analisis Forward Chaining</h6>
           </nav>
       </div>
   </nav>

   <div class="container-fluid py-4">
       <div class="row">
           <div class="col-12">
               <!-- Data Responden -->
               <div class="card mb-5">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 mb-3">
                       <div class="bg-gradient-dark shadow-dark border-radius-lg py-3">
                           <h6 class="text-white text-capitalize ps-3 mb-0">Data Responden</h6>
                       </div>
                   </div>
                   <div class="card-body p-4">
                       <p class="font-weight-bold h6 mb-0">Nama Responden: <span class="text-primary"><?php echo $responden['nama_responden']; ?></span></p>
                   </div>
               </div>

               <?php if (!$ada_rekomendasi): ?>
               <!-- Pesan Error -->
               <div class="card mb-5">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 mb-3">
                       <div class="bg-gradient-danger shadow-danger border-radius-lg py-3">
                           <h6 class="text-white text-capitalize ps-3 mb-0">
                               <i class="material-icons opacity-10">warning</i> Tidak Ada Rekomendasi
                           </h6>
                       </div>
                   </div>
                   <div class="card-body p-4">
                       <div class="alert alert-warning" role="alert">
                           <h6 class="font-weight-bold">Sistem Tidak Dapat Memberikan Rekomendasi</h6>
                           <p class="mb-0"><?php echo nl2br($pesan_error); ?></p>
                       </div>
                   </div>
               </div>
               <?php else: ?>

               <!-- Fakta Section -->
               <div class="card mb-5">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 mb-3">
                       <div class="bg-gradient-primary shadow-primary border-radius-lg py-3">
                           <h6 class="text-white text-capitalize ps-3 mb-0">1. Fakta yang Terpenuhi</h6>
                       </div>
                   </div>
                   <div class="card-body px-4 pb-4">
                       <div class="table-responsive">
                           <table class="table table-striped table-hover align-items-center mb-3">
                               <thead>
                                   <tr>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="5%">No</th>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="15%">Kode Fakta</th>
                                       <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="80%">Deskripsi</th>
                                   </tr>
                               </thead>
                               <tbody class="text-sm">
                               <?php
                               $no = 1;
                               foreach($fakta_ya as $fakta) {
                                   $q_fakta = mysqli_query($koneksi, "SELECT * FROM fakta WHERE kode_fakta='$fakta'");
                                   $d_fakta = mysqli_fetch_array($q_fakta);
                                   echo "<tr>";
                                   echo "<td class='text-center'>".$no++."</td>";
                                   echo "<td class='text-center'>".$d_fakta['kode_fakta']."</td>";
                                   echo "<td>".$d_fakta['deskripsi_fakta']."</td>";
                                   echo "</tr>";
                               }
                               ?>
                               </tbody>
                           </table>
                       </div>
                   </div>
               </div>

               <!-- Proses Section -->
               <div class="card mb-5">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 mb-3">
                       <div class="bg-gradient-info shadow-info border-radius-lg py-3">
                           <h6 class="text-white text-capitalize ps-3 mb-0">2. Proses Forward Chaining</h6>
                       </div>
                   </div>
                   <div class="card-body px-4 pb-4">
                       <div class="table-responsive">
                           <table class="table table-striped table-hover align-items-center mb-3">
                               <thead>
                                   <tr>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="5%">No</th>
                                       <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="40%">IF (Fakta)</th>
                                       <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="40%">THEN (Jurusan)</th>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="15%">Bobot</th>
                                   </tr>
                               </thead>
                               <tbody class="text-sm">
                               <?php
                               $no = 1;
                               foreach($proses_fc as $proses) {
                                   echo "<tr>";
                                   echo "<td class='text-center'>".$no++."</td>";
                                   echo "<td>".$proses['fakta']."</td>";
                                   echo "<td>".$proses['jurusan']."</td>";
                                   echo "<td class='text-center'>".$proses['bobot']."</td>";
                                   echo "</tr>";
                               }
                               ?>
                               </tbody>
                           </table>
                       </div>
                   </div>
               </div>

               <!-- Hasil Section -->
               <div class="card mb-5">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 mb-3">
                       <div class="bg-gradient-warning shadow-warning border-radius-lg py-3">
                           <h6 class="text-white text-capitalize ps-3 mb-0">3. Hasil Rekomendasi Jurusan</h6>
                       </div>
                   </div>
                   <div class="card-body px-4 pb-4">
                       <div class="table-responsive">
                           <table class="table table-striped table-hover align-items-center mb-3">
                               <thead>
                                   <tr>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="10%">Ranking</th>
                                       <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="50%">Jurusan</th>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="20%">Total Bobot</th>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7" width="20%">Persentase</th>
                                   </tr>
                               </thead>
                               <tbody class="text-sm">
                               <?php
                               $ranking = 1;
                               foreach($rekomendasi as $kode_jurusan => $nilai) {
                                   $q_jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan WHERE kode_jurusan='$kode_jurusan'");
                                   $d_jurusan = mysqli_fetch_array($q_jurusan);
                                   $persentase = 0;
                                   if($max_score > 0) {
                                       $persentase = ($nilai / $max_score) * 100;
                                   }
                                   
                                   $bg_class = ($ranking == 1) ? "table-success" : "";
                                   
                                   echo "<tr class='".$bg_class."'>";
                                   echo "<td class='text-center'>".$ranking++."</td>";
                                   echo "<td>".$d_jurusan['nama_jurusan']."</td>";
                                   echo "<td class='text-center'>".number_format($nilai, 2)."</td>";
                                   echo "<td class='text-center'>".number_format($persentase, 2)."%</td>";
                                   echo "</tr>";
                               }
                               ?>
                               </tbody>
                           </table>
                       </div>
                   </div>
               </div>

               <!-- Kesimpulan -->
               <div class="card mb-5">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2 mb-3">
                       <div class="bg-gradient-success shadow-success border-radius-lg py-3">
                           <h6 class="text-white text-capitalize ps-3 mb-0">Kesimpulan</h6>
                       </div>
                   </div>
                   <div class="card-body p-4">
                       <p style="font-size: 16px;" class="mb-0">
                           Berdasarkan analisis menggunakan metode Forward Chaining, 
                           <strong class="text-dark"><?php echo $responden['nama_responden']; ?></strong> 
                           direkomendasikan untuk memilih jurusan 
                           <strong class="text-success"><?php echo $top_rekomendasi['nama_jurusan']; ?></strong>
                           dengan tingkat kesesuaian 
                           <strong class="text-primary"><?php echo number_format($top_rekomendasi['confidence'], 2); ?>%</strong>.
                       </p>
                   </div>
               </div>

               <?php endif; ?>

               <!-- Tombol -->
               <div class="text-end">
                   <a href="index.php" class="btn btn-primary">
                       <i class="material-icons opacity-10">arrow_back</i> Kembali
                   </a>
               </div>

           </div>
       </div>
   </div>
</main>

<?php include '../layout/footers.php'; ?>