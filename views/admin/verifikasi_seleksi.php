<?php include '../partials/sidebar_admin.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    /* --- GLOBAL THEME --- */
    body {
        font-family: 'Poppins', sans-serif !important;
        background: #F3E5F5;
        margin: 0;
        overflow-x: hidden;
    }

    /* --- CONTENT AREA --- */
    #contentAdmin {
        margin-left: 260px;
        padding: 40px !important;
        min-height: 100vh;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    #contentAdmin.expanded {
        margin-left: 80px !important; 
    }

    /* --- TYPOGRAPHY --- */
    h1 {
        color: #4B00D1 !important;
        font-weight: 700 !important;
        font-size: 2rem !important;
        margin-bottom: 10px !important;
        position: relative;
        display: inline-block;
    }

    h1::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: #9A00FF;
        border-radius: 2px;
        margin-top: 5px;
    }

    p { color: #666 !important; font-size: 1rem !important; margin-bottom: 30px !important; }

    /* --- STATS CARDS --- */
    .stats-container {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .stat-card {
        flex: 1;
        min-width: 200px;
        background: #FFFFFF;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        border-left: 5px solid #ccc;
        transition: transform 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover { transform: translateY(-5px); }

    .stat-card h3 {
        font-size: 0.9rem;
        color: #555;
        text-transform: uppercase;
        margin: 0 0 10px 0;
    }

    .stat-card .number {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
    }

    .stat-card i {
        position: absolute;
        right: 20px;
        top: 25px;
        font-size: 2.5rem;
        opacity: 0.2;
    }

    /* Card Colors */
    .card-yellow { border-left-color: #f59e0b; }
    .card-yellow i { color: #f59e0b; }
    
    .card-green { border-left-color: #10b981; }
    .card-green i { color: #10b981; }

    .card-red { border-left-color: #ef4444; }
    .card-red i { color: #ef4444; }


    /* --- FILTER SECTION --- */
    .filter-box {
        background: #FFFFFF;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.05);
        margin-bottom: 20px;
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    input[type="text"], select {
        padding: 12px 15px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 10px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        outline: none;
        transition: all 0.3s;
    }

    input[type="text"]:focus, select:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* --- TABLE STYLING --- */
    table {
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0;
        background: #FFFFFF;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none !important;
    }

    thead {
        background: #4B00D1 !important;
        color: white !important;
    }

    th {
        padding: 18px 15px !important;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        border: none !important;
        text-align: left;
    }

    td {
        padding: 15px !important;
        border-bottom: 1px solid #F0F0F0;
        color: #555;
        vertical-align: middle;
    }

    tbody tr:nth-child(even) { background-color: #F9F9FC; }
    tbody tr:hover td { background-color: #F0E6FF !important; color: #4B00D1 !important; }

    /* --- BADGES --- */
    .badge {
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-pending { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
    .badge-success { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }
    .badge-danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2; }

    /* --- ACTION BUTTONS --- */
    .btn-action {
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        color: white;
        font-size: 0.85rem;
        margin-right: 5px;
        transition: transform 0.2s;
    }
    .btn-action:hover { transform: scale(1.05); }
    
    .btn-view { background: #3b82f6; }
    .btn-accept { background: #10b981; }
    .btn-reject { background: #ef4444; }

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
        .stats-container { flex-direction: column; }
    }

</style>

<div id="contentAdmin">
    <h1>Verifikasi Seleksi</h1>
    <p>Proses seleksi berkas, penilaian skor, dan penentuan status kelayakan mahasiswa.</p>

    <div class="stats-container">
        <div class="stat-card card-yellow">
            <h3>Menunggu Verifikasi</h3>
            <div class="number">45</div>
            <i class="fa-solid fa-clock"></i>
        </div>
        <div class="stat-card card-green">
            <h3>Lolos Seleksi</h3>
            <div class="number">120</div>
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="stat-card card-red">
            <h3>Tidak Lolos</h3>
            <div class="number">15</div>
            <i class="fa-solid fa-times-circle"></i>
        </div>
    </div>

    <div class="filter-box">
        <input type="text" id="searchInput" placeholder="Cari Nama / NIM..." style="flex: 1; min-width: 200px;">
        
        <select id="filterStatus" style="min-width: 150px;">
            <option value="all">Semua Status</option>
            <option value="pending">Menunggu</option>
            <option value="success">Lolos</option>
            <option value="danger">Gagal</option>
        </select>
        
        <select id="filterProdi" style="min-width: 150px;">
            <option value="all">Semua Prodi</option>
            <option>Informatika</option>
            <option>Manajemen</option>
            <option>Hukum</option>
        </select>
    </div>

    <table id="verifikasiTable" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>IPK</th>
                <th>Skor Seleksi</th>
                <th>Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr data-status="pending">
                <td><strong>Asep Ramdani</strong></td>
                <td>20210123</td>
                <td>Informatika</td>
                <td>3.85</td>
                <td><span style="color:#4B00D1; font-weight:bold;">88.5</span></td>
                <td><span class="badge badge-pending">Menunggu</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-view" title="Lihat Detail"><i class="fa-solid fa-eye"></i></button>
                    <button class="btn-action btn-accept" title="Terima"><i class="fa-solid fa-check"></i></button>
                    <button class="btn-action btn-reject" title="Tolak"><i class="fa-solid fa-xmark"></i></button>
                </td>
            </tr>

            <tr data-status="success">
                <td><strong>Siti Aminah</strong></td>
                <td>20210124</td>
                <td>Manajemen</td>
                <td>3.90</td>
                <td><span style="color:#4B00D1; font-weight:bold;">92.0</span></td>
                <td><span class="badge badge-success">Lolos</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-view" title="Lihat Detail"><i class="fa-solid fa-eye"></i></button>
                </td>
            </tr>

            <tr data-status="danger">
                <td><strong>Budi Santoso</strong></td>
                <td>20210125</td>
                <td>Hukum</td>
                <td>2.90</td>
                <td><span style="color:#4B00D1; font-weight:bold;">65.0</span></td>
                <td><span class="badge badge-danger">Gagal</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-view" title="Lihat Detail"><i class="fa-solid fa-eye"></i></button>
                </td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const table = document.getElementById('verifikasiTable');
    const trs = table.getElementsByTagName('tr');

    function filterTable() {
        const filterValue = filterStatus.value;
        const searchValue = searchInput.value.toLowerCase();

        for (let i = 1; i < trs.length; i++) { // Mulai dari 1 untuk skip header
            let tr = trs[i];
            let status = tr.getAttribute('data-status');
            let text = tr.innerText.toLowerCase();

            // Logika Filter
            let statusMatch = (filterValue === 'all') || (status === filterValue);
            let searchMatch = text.includes(searchValue);

            if (statusMatch && searchMatch) {
                tr.style.display = '';
            } else {
                tr.style.display = 'none';
            }
        }
    }

    searchInput.addEventListener('keyup', filterTable);
    filterStatus.addEventListener('change', filterTable);
</script>