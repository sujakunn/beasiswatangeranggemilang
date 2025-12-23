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

    /* Maximize saat sidebar kecil */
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
    .stats-box {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .card {
        flex: 1;
        min-width: 220px;
        background: #FFFFFF;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        border-left: 5px solid #ccc; /* Default border */
        position: relative;
        transition: transform 0.3s;
        overflow: hidden;
    }

    .card:hover { transform: translateY(-5px); }

    .card h3 {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        margin: 0 0 10px 0;
        letter-spacing: 0.5px;
    }

    .card .number {
        font-size: 2rem;
        font-weight: 700;
        color: #333;
    }

    /* Icon Background */
    .card i {
        position: absolute;
        right: 20px;
        top: 25px;
        font-size: 2.5rem;
        opacity: 0.15;
    }

    /* Card Colors */
    .card-purple { border-left-color: #9A00FF; }
    .card-purple i { color: #9A00FF; }
    
    .card-yellow { border-left-color: #f59e0b; }
    .card-yellow i { color: #f59e0b; }

    .card-green { border-left-color: #10b981; }
    .card-green i { color: #10b981; }

    /* --- FILTER SECTION --- */
    .filter-container {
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
        min-width: 150px;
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
        font-size: 0.9rem;
    }

    tbody tr:nth-child(even) { background-color: #F9F9FC; }
    tbody tr:hover td { background-color: #F0E6FF !important; color: #4B00D1 !important; }

    /* --- COMPONENTS --- */
    /* Evidence Button */
    .btn-evidence {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #eff6ff;
        color: #3b82f6;
        padding: 5px 12px;
        border-radius: 50px;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid #dbeafe;
        transition: 0.3s;
    }
    .btn-evidence:hover { background: #3b82f6; color: white; border-color: #3b82f6; }

    /* Action Buttons */
    .btn-action {
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        color: white;
        transition: transform 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 2px;
    }
    .btn-action:hover { transform: scale(1.15); }
    
    .btn-approve { background: #10b981; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3); }
    .btn-reject { background: #ef4444; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); }

    /* Status Badge */
    .badge { padding: 5px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    .status-pending { background: #fffbeb; color: #b45309; border: 1px solid #fcd34d; }
    .status-valid { background: #ecfdf5; color: #047857; border: 1px solid #6ee7b7; }
    .status-invalid { background: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5; }

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
        .stats-box { flex-direction: column; }
    }

</style>

<div id="contentAdmin">
    <h1>Verifikasi Laporan Kegiatan</h1>
    <p>Review laporan kegiatan (akademik/non-akademik) dari seluruh mahasiswa.</p>

    <div class="stats-box">
        <div class="card card-purple">
            <h3>Total Laporan</h3>
            <div class="number">150</div>
            <i class="fa-solid fa-list-check"></i>
        </div>
        <div class="card card-yellow">
            <h3>Menunggu Review</h3>
            <div class="number">25</div>
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div class="card card-green">
            <h3>Laporan Valid</h3>
            <div class="number">115</div>
            <i class="fa-solid fa-check-double"></i>
        </div>
    </div>

    <div class="filter-container">
        <input type="text" id="searchInput" placeholder="Cari Nama / Kegiatan..." style="flex: 1; min-width: 200px;">
        
        <select id="filterJenis" style="min-width: 150px;">
            <option value="all">Semua Jenis</option>
            <option>Akademik</option>
            <option>Non-Akademik</option>
            <option>Organisasi</option>
        </select>

        <select id="filterStatus" style="min-width: 150px;">
            <option value="all">Semua Status</option>
            <option value="pending">Menunggu</option>
            <option value="valid">Valid</option>
            <option value="invalid">Tidak Valid</option>
        </select>
    </div>

    <table id="kegiatanTable" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Mahasiswa</th>
                <th>Nama Kegiatan</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Bukti</th>
                <th>Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr data-status="pending" data-jenis="Organisasi">
                <td><strong>Asep Ramdani</strong><br><span style="font-size:0.8rem; color:#888;">NIM: 20210123</span></td>
                <td>Ketua Panitia Ospek</td>
                <td>Organisasi</td>
                <td>20 Feb 2025</td>
                <td><a href="#" class="btn-evidence" target="_blank"><i class="fa-solid fa-image"></i> Foto</a></td>
                <td><span class="badge status-pending">Menunggu</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-approve" title="Validasi"><i class="fa-solid fa-check"></i></button>
                    <button class="btn-action btn-reject" title="Tolak"><i class="fa-solid fa-xmark"></i></button>
                </td>
            </tr>

            <tr data-status="valid" data-jenis="Akademik">
                <td><strong>Siti Aminah</strong><br><span style="font-size:0.8rem; color:#888;">NIM: 20210124</span></td>
                <td>Seminar Internasional</td>
                <td>Akademik</td>
                <td>15 Feb 2025</td>
                <td><a href="#" class="btn-evidence" target="_blank"><i class="fa-solid fa-file-pdf"></i> Sertifikat</a></td>
                <td><span class="badge status-valid">Valid</span></td>
                <td style="text-align: center; color:#ccc;">
                    <i class="fa-solid fa-lock"></i> Selesai
                </td>
            </tr>

            <tr data-status="invalid" data-jenis="Non-Akademik">
                <td><strong>Budi Santoso</strong><br><span style="font-size:0.8rem; color:#888;">NIM: 20210125</span></td>
                <td>Liburan Kelas</td>
                <td>Non-Akademik</td>
                <td>10 Feb 2025</td>
                <td><a href="#" class="btn-evidence" target="_blank"><i class="fa-solid fa-image"></i> Foto</a></td>
                <td><span class="badge status-invalid">Tidak Valid</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-approve" title="Validasi Ulang"><i class="fa-solid fa-rotate-right"></i></button>
                </td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const filterJenis = document.getElementById('filterJenis');
    const table = document.getElementById('kegiatanTable');
    const trs = table.getElementsByTagName('tr');

    function filterTable() {
        const statusVal = filterStatus.value;
        const jenisVal = filterJenis.value;
        const searchVal = searchInput.value.toLowerCase();

        for (let i = 1; i < trs.length; i++) {
            let tr = trs[i];
            let statusAttr = tr.getAttribute('data-status');
            let jenisAttr = tr.getAttribute('data-jenis');
            let text = tr.innerText.toLowerCase();

            let statusMatch = (statusVal === 'all') || (statusAttr === statusVal);
            let jenisMatch = (jenisVal === 'all') || (jenisAttr === jenisVal);
            let searchMatch = text.includes(searchVal);

            if (statusMatch && jenisMatch && searchMatch) {
                tr.style.display = '';
            } else {
                tr.style.display = 'none';
            }
        }
    }

    searchInput.addEventListener('keyup', filterTable);
    filterStatus.addEventListener('change', filterTable);
    filterJenis.addEventListener('change', filterTable);
</script>