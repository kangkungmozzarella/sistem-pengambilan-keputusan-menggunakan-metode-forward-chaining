<?php include '../layout/headers.php'; ?>
<?php include '../layout/sidebars.php'; ?>
<?php
include '../../config/session_check.php';
?>

<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
   <div class="container-fluid py-4">
       <nav aria-label="breadcrumb">
           <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
               <li class="breadcrumb-item text-sm"><a href="../dashboard/">Dashboard</a></li>
               <li class="breadcrumb-item text-sm active">Proses SPK FC</li>
           </ol>
           <h6 class="font-weight-bolder mb-4">Proses SPK Forward Chaining</h6>
       </nav>

       <div class="row">
           <div class="col-12">
               <div class="card my-4">
                   <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                       <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                           <h6 class="text-white text-capitalize ps-3">Pilih Responden</h6>
                       </div>
                   </div>
                   <div class="card-body px-4 pb-2">
                       <!-- Search Box -->
                       <div class="row mb-3">
                           <div class="col-md-6">
                               <div class="input-group input-group-outline">
                                   <label class="form-label">Cari Nama Responden...</label>
                                   <input type="text" class="form-control" id="searchInput" onkeyup="searchResponden()">
                               </div>
                           </div>
                           <div class="col-md-6">
                               <span id="searchInfo" class="text-sm text-muted"></span>
                           </div>
                       </div>

                       <div class="table-responsive p-0">
                           <table class="table align-items-center mb-0" id="respondenTable">
                               <thead>
                                   <tr>
                                       <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Responden</th>
                                       <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                                   </tr>
                               </thead>
                               <tbody id="respondenTableBody">
                                   <?php
                                   include '../../config/koneksi.php';
                                   $query = mysqli_query($koneksi, "SELECT * FROM data_penelitian ORDER BY nama_responden ASC");
                                   $total_responden = mysqli_num_rows($query);
                                   while($data = mysqli_fetch_array($query)) {
                                   ?>
                                   <tr class="responden-row">
                                       <td>
                                           <div class="d-flex px-2 py-1">
                                               <div class="d-flex flex-column justify-content-center">
                                                   <h6 class="mb-0 text-sm responden-name"><?php echo $data['nama_responden']; ?></h6>
                                               </div>
                                           </div>
                                       </td>
                                       <td class="align-middle text-center">
                                           <a href="hasil_spk.php?id=<?php echo $data['id']; ?>" 
                                              class="btn btn-primary btn-sm">
                                               <i class="material-icons opacity-10">psychology</i> Proses
                                           </a>
                                       </td>
                                   </tr>
                                   <?php } ?>
                               </tbody>
                           </table>
                           
                           <!-- No Results Message -->
                           <div id="noResults" class="text-center py-4" style="display: none;">
                               <div class="alert alert-info" role="alert">
                                   <i class="material-icons opacity-10">search_off</i>
                                   <strong>Tidak ditemukan</strong><br>
                                   Tidak ada responden yang sesuai dengan pencarian "<span id="searchTerm"></span>"
                               </div>
                           </div>
                       </div>
                       
                       <!-- Info Footer -->
                       <div class="row mt-3">
                           <div class="col-12">
                               <small class="text-muted">
                                   Total: <span id="totalCount"><?php echo $total_responden; ?></span> responden
                                   <span id="filteredCount" style="display: none;"> | Ditampilkan: <span id="visibleCount">0</span></span>
                               </small>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
</main>

<script>
function searchResponden() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('respondenTableBody');
    const rows = table.getElementsByClassName('responden-row');
    const noResults = document.getElementById('noResults');
    const searchTerm = document.getElementById('searchTerm');
    const filteredCount = document.getElementById('filteredCount');
    const visibleCount = document.getElementById('visibleCount');
    const searchInfo = document.getElementById('searchInfo');
    
    let visibleRows = 0;
    
    // Loop through all table rows
    for (let i = 0; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByClassName('responden-name')[0];
        if (nameCell) {
            const txtValue = nameCell.textContent || nameCell.innerText;
            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                rows[i].style.display = '';
                visibleRows++;
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
    
    // Show/hide no results message
    if (visibleRows === 0 && filter !== '') {
        noResults.style.display = 'block';
        searchTerm.textContent = input.value;
        table.parentNode.style.display = 'none';
    } else {
        noResults.style.display = 'none';
        table.parentNode.style.display = 'block';
    }
    
    // Update counters
    if (filter !== '') {
        filteredCount.style.display = 'inline';
        visibleCount.textContent = visibleRows;
        searchInfo.textContent = `Menampilkan ${visibleRows} dari ${rows.length} responden`;
    } else {
        filteredCount.style.display = 'none';
        searchInfo.textContent = '';
    }
}

// Real-time search as user types
document.getElementById('searchInput').addEventListener('input', function() {
    searchResponden();
});

// Clear search when input is focused and empty
document.getElementById('searchInput').addEventListener('focus', function() {
    if (this.value === '') {
        searchResponden();
    }
});

// Highlight search terms (optional enhancement)
function highlightSearchTerm() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const rows = document.getElementsByClassName('responden-row');
    
    for (let i = 0; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByClassName('responden-name')[0];
        if (nameCell && filter !== '') {
            const originalText = nameCell.getAttribute('data-original') || nameCell.textContent;
            if (!nameCell.getAttribute('data-original')) {
                nameCell.setAttribute('data-original', originalText);
            }
            
            const regex = new RegExp(`(${filter})`, 'gi');
            const highlightedText = originalText.replace(regex, '<mark>$1</mark>');
            nameCell.innerHTML = highlightedText;
        } else if (nameCell && nameCell.getAttribute('data-original')) {
            nameCell.textContent = nameCell.getAttribute('data-original');
        }
    }
}

// Add highlight functionality to search
document.getElementById('searchInput').addEventListener('input', function() {
    searchResponden();
    highlightSearchTerm();
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+F or Cmd+F to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        document.getElementById('searchInput').focus();
    }
    
    // Escape to clear search
    if (e.key === 'Escape') {
        const searchInput = document.getElementById('searchInput');
        if (searchInput === document.activeElement) {
            searchInput.value = '';
            searchResponden();
            highlightSearchTerm();
        }
    }
});
</script>

<style>
/* Custom styles for search functionality */
#searchInput:focus {
    border-color: #e91e63;
    box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
}

.responden-row {
    transition: all 0.3s ease;
}

.responden-row:hover {
    background-color: rgba(233, 30, 99, 0.05);
}

mark {
    background-color: #fff3cd;
    color: #856404;
    padding: 0.1em 0.2em;
    border-radius: 0.2em;
}

.table thead th {
    border-bottom: 1px solid #e9ecef;
}

/* Loading animation for search */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.searching {
    animation: pulse 1s infinite;
}

/* Search info styling */
#searchInfo {
    font-style: italic;
    color: #6c757d;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .input-group-outline {
        margin-bottom: 1rem;
    }
}
</style>

<?php include '../layout/footers.php'; ?>