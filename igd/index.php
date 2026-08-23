<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Jadwal IGD - Data Petugas</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* ========================================================================= */
    /* GLOBAL STYLES & LAYOUT */
    /* ========================================================================= */
    :root {
        --sidebar-width: 240px;
        --topbar-height: 55px;
        --color-primary: #28a745; /* Hijau */
        --color-dark: #212529; /* Hitam Sidebar */
        --color-darker: #1f1f1f; /* Hitam Sidebar Profile */
        --color-active-bg: #343a40; /* Background menu aktif */
    }
    
    body {
        background: #f4f6f9;
        font-family: "Poppins", "Segoe UI", Arial, sans-serif;
        font-size: 0.95rem; 
        transition: .3s;
        /* Padding bottom ditambahkan untuk memberi ruang pada footer fixed */
        padding-bottom: 50px; 
    }

    /* TOP NAVBAR */
    .topbar {
        position: fixed;
        width: 100%;
        top: 0;
        height: var(--topbar-height);
        background: #1e7209;
        color: white; 
        padding: 0 20px;
        z-index: 1001;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .topbar h5 {
        font-size: 1.15rem;
        color: white; 
        font-weight: 700;
    }
    #menuBtn {
        color: white; 
        font-size: 1.25rem;
    }

    /* TOPBAR PROFILE */
    .profile-img {
        width: 30px; 
        height: 30px; 
        border-radius: 4px; 
        object-fit: cover;
        margin-right: 8px;
        border: 2px solid white;
    }
    .profile-dropdown-toggle {
        display: flex;
        align-items: center;
        cursor: pointer;
        padding: 5px 0;
        color: white !important; 
    }
    .topbar .profile-name {
        font-weight: 500;
        margin-right: 5px;
        display: none; 
        font-size: 0.9rem; 
    }
    
    /* SIDEBAR */
    .sidebar {
        height: 100vh;
        width: var(--sidebar-width);
        background: var(--color-dark);
        position: fixed;
        left: 0;
        top: 0; 
        padding-top: var(--topbar-height);
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        overflow-y: auto;
    }
    .sidebar.collapsed {
        width: 70px;
    }
    .sidebar a {
        padding: 10px 20px; 
        font-size: 0.9rem; 
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ccc;
        transition: 0.2s;
        white-space: nowrap;
        text-decoration: none;
        border-left: 3px solid transparent;
    }
    .sidebar a:hover, .sidebar a.active {
        background: var(--color-active-bg);
        color: white;
        padding-left: 25px;
        border-left: 3px solid var(--color-primary); 
    }

    /* PROFILE DI SIDEBAR */
    .profile-sidebar {
        padding: 15px 20px;
        background: var(--color-darker); 
        color: white;
        margin-bottom: 5px;
        border-bottom: 1px solid #333;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .profile-sidebar-img {
        width: 40px;
        height: 40px;
        border-radius: 4px; 
        object-fit: cover;
        border: 2px solid var(--color-primary); 
        flex-shrink: 0;
    }
    .profile-sidebar-name {
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 0;
    }
    .profile-sidebar-role {
        font-size: 0.75rem;
        opacity: 0.7;
        margin-top: -3px;
    }
    .sidebar.collapsed .profile-sidebar .profile-sidebar-name,

    .sidebar.collapsed .profile-sidebar .profile-sidebar-role {
        display: none;
    }

    /* CONTENT */
    .content {
        margin-left: var(--sidebar-width);
        padding: 80px 20px 25px; 
        transition: margin-left 0.3s ease;
        /* Padding-bottom dihapus karena sudah diatur di body */
    }
    .sidebar.collapsed ~ .content {
        margin-left: 70px;
    }

    /* CARD & TABLE STYLES */
    .card {
        border-radius: 10px; 
    }
    .card-header {
        background-color: #a79228 !important;
        padding: 12px 20px; 
        font-size: 1rem;
        color: white; 
        display: flex;
        align-items: center;
        justify-content: space-between; 
    }
    .card-header h4 {
        margin-bottom: 0;
    }

    /* Styling Show Entries & Search Box */
    .search-box {
        position: relative;
        max-width: 300px; 
        width: 100%;
    }
    .search-box input {
        width: 100%;
        padding: 10px 10px 10px 35px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 0.9rem;
    }
    .search-box .fa-search {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 0.9rem;
        pointer-events: none; 
    }
    
    #rowsPerPageSelect {
        max-width: 80px; 
    }

    /* Table & Sorting */
    .table {
        font-size: 0.9rem;
    }
    .table thead th {
        background: var(--color-dark);
        color: white;
        padding: 10px;
    }
    
    .table thead th.sortable {
        cursor: pointer;
        position: relative;
        text-align: left;
        padding-right: 25px; 
    }
    .table thead th.sortable .sort-icon {
        position: absolute;
        top: 50%;
        right: 8px;
        transform: translateY(-50%);
        line-height: 1;
        opacity: 0.6;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .table thead th.sortable .sort-icon .fa-sort-up,
    .table thead th.sortable .sort-icon .fa-sort-down {
        color: #ddd; 
        font-size: 0.7em;
        line-height: 0.5; 
    }
    .table thead th.sortable.asc .sort-icon .fa-sort-up {
        color: var(--color-primary); 
        opacity: 1;
    }
    .table thead th.sortable.desc .sort-icon .fa-sort-down {
        color: var(--color-primary); 
        opacity: 1;
    }
    
    /* FOOTER STYLES BARU */
    .footer {
        position: fixed;
        bottom: 0;
        left: var(--sidebar-width); /* Mulai dari akhir sidebar */
        right: 0;
        height: 40px; /* Tinggi footer */
        background-color: white;
        border-top: 1px solid #dee2e6;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.85rem;
        color: #6c757d;
        z-index: 1000;
        transition: left 0.3s ease;
    }

    .sidebar.collapsed ~ .footer {
        left: 70px; /* Sesuaikan jika sidebar collapse */
    }

    /* DARK MODE FOOTER */
    body.dark .footer {
        background-color: #1f1f1f;
        border-top: 1px solid #3a3a3a;
        color: #bbb;
    }

    /* DARK MODE */
    body.dark {
        background: #121212;
        color: white;
    }
    body.dark .topbar {
        background: #1f1f1f;
    }
    body.dark .sidebar, body.dark .sidebar a:hover, body.dark .sidebar a.active {
        background: #1f1f1f;
    }
    body.dark .profile-sidebar {
        background: #2c2c2c;
    }
    body.dark .search-box input {
        background: #333;
        border-color: #444;
        color: white;
    }
    body.dark .search-box .fa-search {
        color: #aaa;
    }
    body.dark .card {
        background: #2c2c2c;
        border: 1px solid #3a3a3a;
        color: white;
    }
    body.dark .card-header {
        background-color: #1e7e34 !important;
    }
    body.dark .table thead th {
        background: #1f1f1f;
    }
    body.dark .modal-content {
        background-color: #2c2c2c;
        color: white;
    }
    body.dark .modal-header {
        border-bottom: 1px solid #3a3a3a;
    }
    body.dark .form-control {
        background-color: #333;
        border-color: #444;
        color: white;
    }
    body.dark .btn-secondary {
        background-color: #444;
        border-color: #555;
    }
    body.dark #darkMode {
        background-color: #555; 
        border-color: #666;
    }

    /* RESPONSIVE */
    @media(min-width: 768px) {
        .topbar .profile-name {
            display: inline;
        }
    }
    /* Aturan untuk tampilan mobile */
    @media (max-width: 767px) {
        .footer {
            left: 0 !important; /* Footer memenuhi lebar penuh di mobile */
            padding: 0 10px;
        }
    }
</style>
</head>

<body>


<div class="topbar">
    <div class="d-flex align-items-center">
        <button id="menuBtn" class="btn"><i class="fa-solid fa-bars"></i></button>
        <h5 class="m-0 ml-3">Jadwal IGD</h5> 
    </div>
    
    <div class="d-flex align-items-center">
        <ul class="navbar-nav mr-3">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa-solid fa-bell"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="#">Notifikasi 1</a>
                    <a class="dropdown-item" href="#">Notifikasi 2</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Lihat Semua</a>
                </div>
            </li>
        </ul>
        
        <div class="nav-item dropdown">
            <a class="nav-link profile-dropdown-toggle" id="profileDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="profile-name">Admin Staff</span>
                <img src="https://i.pravatar.cc/150?img=1" class="profile-img" alt="Profile Image"> 
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="profileDropdown">
                <a class="dropdown-item" href="#"><i class="fa-solid fa-user-circle mr-2"></i> Profil Saya</a>
                <a class="dropdown-item" href="#"><i class="fa-solid fa-gear mr-2"></i> Pengaturan</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#"><i class="fa-solid fa-right-from-bracket mr-2"></i> Logout</a>
            </div>
        </div>
        
        <button id="darkMode" class="btn btn-warning btn-sm ml-3" title="Toggle Dark Mode">
            <i class="fa-solid fa-moon"></i>
        </button>
    </div>
</div>

<div class="sidebar" id="sidebar">
    
    <div class="profile-sidebar">
        <img src="https://i.pravatar.cc/150?img=1" class="profile-sidebar-img" alt="Profile Image Large">
        <div>
            <p class="profile-sidebar-name mb-0">Admin Staff</p>
            <p class="profile-sidebar-role mb-0">Administrator</p>
        </div>
    </div>
    
    <a href="#" class="active"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
    <a href="#"><i class="fa-solid fa-users"></i><span>Data Petugas</span></a>
    <a href="#"><i class="fa-solid fa-hospital"></i><span>Layanan</span></a>
    <a href="#"><i class="fa-solid fa-clock"></i><span>Shift</span></a>
    <a href="#"><i class="fa-solid fa-map-location-dot"></i><span>Area</span></a>
    <a href="#"><i class="fa-solid fa-gear"></i><span>Pengaturan</span></a>
    <a href="#"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
</div>


<div class="content">
    
    <div class="card shadow">
        
        <div class="card-header bg-success text-white">
            
            <h4 class="mb-0">Data Petugas <i class="fa-solid fa-users ml-2"></i></h4>
            
            <button class="btn btn-light btn-sm" data-toggle="modal" data-target="#modalTambah" style="color: var(--color-primary); font-weight: 500;">
                <i class="fa-solid fa-user-plus"></i> Tambah Petugas
            </button>
            
        </div>

        <div class="card-body">
            
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                
                <div class="d-flex align-items-center flex-wrap"> 
                    
                    
                    <div class="search-box mb-2 mb-md-0">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari petugas...">
                    </div>
                    
                </div>
                
                 <div class="mr-3 mb-2 mb-md-0">
                        <select id="rowsPerPageSelect" class="form-control form-control-sm" style="width: 70px;">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="30" selected>30</option> 
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                
                
            
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabelPetugas">
                    <thead>
                        <tr>
                            <th width="50" class="text-center">No</th> 
                            <th class="sortable" data-column="1"><div align="left">Nama Petugas <span class="sort-icon"><i class="fa-solid fa-sort-up"></i><i class="fa-solid fa-sort-down"></i></span></div></th>
                            <th class="sortable" data-column="2"><div align="center">Shift Jaga <span class="sort-icon"><i class="fa-solid fa-sort-up"></i><i class="fa-solid fa-sort-down"></i></span></div></th>
                            <th class="sortable" data-column="3"><div align="center">Area Zona <span class="sort-icon"><i class="fa-solid fa-sort-up"></i><i class="fa-solid fa-sort-down"></i></span></div></th>
                            <th width="160" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="dataBody">
                        
                    <?php
require_once('inc/koneksi.php');
$connect = mysqli_connect($server,$username,$password,$db_siap_igd);

$query = "SELECT * FROM insert_jadwal ";
if(isset($_POST['qcari'])){
    $qcari = $_POST['qcari'];
    $query = "SELECT * FROM insert_jadwal
              WHERE nama LIKE '%$qcari%' 
              OR shift LIKE '%$qcari%' 
              OR area LIKE '%$qcari%')";
}

$result = mysqli_query($connect,$query);
$no = 1;

while($rows = mysqli_fetch_object($result)){
?>
                        <tr data-no="<?php echo $no; ?>">
                            <td class="text-center"><?php echo $no; ?></td>
                            <td><?php echo $rows->nama; ?></td>
                            <td class="text-center"><?php echo $rows->shift; ?></td>
                            <td class="text-center"><?php echo $rows->area; ?></td>
                            <td class="text-center">
                                <button class="btn btn-info btn-sm" title="Edit"><i class="fa-solid fa-edit"></i></button>
                                <button class="btn btn-danger btn-sm" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php $no; } ?>
                    
                    </tbody>
                </table>
            </div>

            <ul class="pagination justify-content-center" id="pagination"></ul>

        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalTambahLabel">Tambah Petugas Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Form penambahan petugas akan diletakkan di sini.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-success">Simpan Data</button>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="copyright">
        Informasi Jadwal IGD  &copy; SIM-IT. All rights reserved
    </div>
    <div class="version">
        Versi 2.0.0
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    
    /* -------------------------------------- */
    /* I. SIDEBAR COLLAPSE & DARK MODE */
    /* -------------------------------------- */
    
    // Sidebar Toggle
    $("#menuBtn").click(function() {
        if (window.innerWidth > 768) {
            $("#sidebar").toggleClass("collapsed");
        } else {
            $("#sidebar").toggleClass("active");
        }
    });

    // Auto-hide sidebar on mobile when clicking outside
    $(document).on('click', function(event) {
        if (window.innerWidth <= 768 && $("#sidebar").hasClass("active")) {
            if (!$(event.target).closest('#sidebar, #menuBtn').length) {
                $("#sidebar").removeClass("active");
            }
        }
    });

    // Dark Mode Toggle
    $("#darkMode").click(function() {
        $("body").toggleClass("dark");
        const icon = $(this).find('i');
        if ($("body").hasClass("dark")) {
            icon.removeClass('fa-moon').addClass('fa-sun');
            localStorage.setItem("darkMode", "on");
        } else {
            icon.removeClass('fa-sun').addClass('fa-moon');
            localStorage.removeItem("darkMode");
        }
    });

    // Load Dark Mode status
    if (localStorage.getItem("darkMode") === "on") {
        $("body").addClass("dark");
        $("#darkMode").find('i').removeClass('fa-moon').addClass('fa-sun');
    }

    /* -------------------------------------- */
    /* II. PAGINATION, SEARCH, & ENTRIES */
    /* -------------------------------------- */
    
    let rowsPerPage = 30; // Default
    // Ambil data dari tbody sebelum paginasi pertama
    const initialRows = $("#dataBody tr"); 
    let currentPage = 1;

    function getCurrentRowsPerPage() {
        return parseInt($("#rowsPerPageSelect").val());
    }

    function updatePagination(rowsToPaginate) {
        rowsPerPage = getCurrentRowsPerPage(); 
        
        let rowsCount = rowsToPaginate.length;
        let pageCount = Math.ceil(rowsCount / rowsPerPage);
        const $pagination = $("#pagination");
        
        $pagination.empty();

        if (pageCount > 1) {
            
            // 1. Tombol Previous
            const $prevItem = $(`<li class="page-item"><a class="page-link" href="#" data-action="prev"><i class="fa-solid fa-chevron-left"></i></a></li>`);
            if (currentPage === 1) $prevItem.addClass('disabled');
            $pagination.append($prevItem);

            // 2. Tombol Angka Halaman
            for (let i = 1; i <= pageCount; i++) {
                $pagination.append(`<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`);
            }
            
            // 3. Tombol Next
            const $nextItem = $(`<li class="page-item"><a class="page-link" href="#" data-action="next"><i class="fa-solid fa-chevron-right"></i></a></li>`);

            if (currentPage === pageCount) $nextItem.addClass('disabled');
            $pagination.append($nextItem);

            // Pastikan currentPage tidak melebihi jumlah halaman baru
            currentPage = Math.min(currentPage, pageCount);
            if(currentPage < 1) currentPage = 1;
            
            $pagination.find(`[data-page="${currentPage}"]`).parent().addClass("active");
        }
        showPage(currentPage, rowsToPaginate, pageCount);
    }
    
    function showPage(page, rowsToDisplay, pageCount) {
        currentPage = page;
        const currentRowsPerPage = getCurrentRowsPerPage(); 
        
        rowsToDisplay.hide();
        rowsToDisplay.each(function(i) {
            if (i >= (page - 1) * currentRowsPerPage && i < page * currentRowsPerPage) {
                $(this).show();
            }
        });
        
        // Update kelas active dan disabled
        $("#pagination li").removeClass("active disabled");
        $(`#pagination a[data-page="${page}"]`).parent().addClass("active");

        if (currentPage === 1) {
            $(`#pagination a[data-action="prev"]`).parent().addClass("disabled");
        }
        if (currentPage === pageCount) {
            $(`#pagination a[data-action="next"]`).parent().addClass("disabled");
        }

        
        // Update nomor urut (kolom No)
        let visibleRows = rowsToDisplay.filter(':visible');
        visibleRows.each(function(index) {
             if (index < currentRowsPerPage) {
                 $(this).find('td:first').text((currentPage - 1) * currentRowsPerPage + index + 1);
             }
        });
    }
    
    // Fungsi untuk mendapatkan baris yang difilter dari input search
    function getFilteredRows() {
        let value = $("#searchInput").val().toLowerCase();
        
        return initialRows.filter(function() {
            return $(this).text().toLowerCase().indexOf(value) > -1;
        });
    }


    // Event: Change Rows Per Page
    $("#rowsPerPageSelect").on("change", function() {
        currentPage = 1; // Reset ke halaman 1 saat entries berubah
        updatePagination(getFilteredRows());
    });

    // Event: Pagination Link Click
    $("#pagination").on("click", "a", function(e) {
        e.preventDefault();
        const $this = $(this);
        let newPage = currentPage;
        let rows = getFilteredRows();
        
        if ($this.data('action') === 'prev' && !$(this).parent().hasClass('disabled')) {
            newPage = currentPage - 1;
        } else if ($this.data('action') === 'next' && !$(this).parent().hasClass('disabled')) {
            newPage = currentPage + 1;
        } else if ($this.data('page')) {
            newPage = parseInt($this.data('page'));
        }
        
        if (newPage !== currentPage) {
             updatePagination(rows); // Panggil updatePagination agar tombol Previous/Next diperbarui
             showPage(newPage, rows, Math.ceil(rows.length / getCurrentRowsPerPage()));
        }

    });

    // Event: Search Input Keyup
    $("#searchInput").on("keyup", function() {
        let filteredRows = getFilteredRows();
        
        // Toggle visibility untuk semua baris (diperlukan untuk fungsi filter)
        initialRows.each(function() {
            $(this).toggle(filteredRows.get().includes(this));
        });
        
        currentPage = 1; // Reset ke halaman 1 saat search
        updatePagination(filteredRows);
    });

    /* -------------------------------------- */
    /* III. SORTING LOGIC */
    /* -------------------------------------- */
    
    let sortDirection = null;
    let sortColumn = null;

    $(".sortable").click(function() {
        let newSortColumn = $(this).data('column');

        // Hapus kelas sorting dari semua kolom
        $(".sortable").removeClass('asc desc');

        if (sortColumn === newSortColumn) {
            if (sortDirection === 'asc') {
                sortDirection = 'desc';
            } else if (sortDirection === 'desc') {
                sortDirection = null; // Kembali ke kondisi unsorted (urutan data-no awal)
            } else {
                sortDirection = 'asc';
            }
        } else {
            sortColumn = newSortColumn;
            sortDirection = 'asc';
        }

        if (sortDirection) {
            $(this).addClass(sortDirection);
            sortRows(sortColumn, sortDirection);
        } else {
            // Kembali ke urutan awal (berdasarkan data-no)
            sortColumn = null;
            initialRows.sort(function(a, b) {
                return parseInt($(a).data('no')) - parseInt($(b).data('no'));
            });
            $("#dataBody").empty().append(initialRows);
            
            updatePagination(getFilteredRows()); // Re-trigger search/pagination
        }
    });

    function sortRows(colIndex, direction) {
        let rowsArray = initialRows.get(); 
        
        rowsArray.sort(function(a, b) {
            let aText = $(a).find('td').eq(colIndex).text().toLowerCase();
            let bText = $(b).find('td').eq(colIndex).text().toLowerCase();
            
            let comparison = 0;
            if (aText > bText) {
                comparison = 1;
            } else if (aText < bText) {
                comparison = -1;
            }

            return (direction === 'desc') ? (comparison * -1) : comparison;
        });

        $("#dataBody").empty().append(rowsArray);
        
        updatePagination(getFilteredRows()); // Re-trigger search/pagination
    }
    
    // IV. INITIALIZATION
    // Panggil updatePagination saat dokumen siap
    updatePagination(initialRows); 
});
</script>

</body>
</html>