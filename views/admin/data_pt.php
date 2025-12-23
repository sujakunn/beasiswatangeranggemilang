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
        border-left: 5px solid #ccc;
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
    
    .card-blue { border-left-color: #3b82f6; }
    .card-blue i { color: #3b82f6; }

    .card-orange { border-left-color: #f97316; }
    .card-orange i { color: #f97316; }

    /* --- FILTER & ACTION SECTION --- */
    .action-bar {
        background: #FFFFFF;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.05);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .filter-group {
        display: flex;
        gap: 10px;
        flex: 1;
        min-width: 250px;
    }

    input[type="text"], select {
        padding: 12px 15px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 10px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        outline: none;
        transition: all 0.3s;
        width: 100%;
    }

    input[type="text"]:focus, select:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* Button Add */
    .btn-add {
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(154, 0, 255, 0.3);
        transition: 0.3s;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-add:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(154, 0, 255, 0.5); color: white; }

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

    /* Logo PT */
    .logo-pt {
        width: 40px;
        height: 40px;
        object-fit: contain;
        background: #fff;
        border-radius: 50%;
        padding: 2px;
        border: 1px solid #eee;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        vertical-align: middle;
        margin-right: 10px;
    }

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
    
    .btn-edit { background: #f59e0b; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3); }
    .btn-delete { background: #ef4444; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3); }

    /* Status Badge */
    .badge { padding: 5px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    .status-active { background: #ecfdf5; color: #047857; border: 1px solid #6ee7b7; }
    .status-inactive { background: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5; }

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
        .stats-box { flex-direction: column; }
        .action-bar { flex-direction: column; align-items: stretch; }
        .btn-add { justify-content: center; }
    }

</style>

<div id="contentAdmin">
    <h1>Data Perguruan Tinggi</h1>
    <p>Kelola daftar mitra perguruan tinggi, monitoring kuota, dan status kerjasama.</p>

    <div class="stats-box">
        <div class="card card-purple">
            <h3>Total Kampus</h3>
            <div class="number">24</div>
            <i class="fa-solid fa-building-columns"></i>
        </div>
        <div class="card card-blue">
            <h3>PT Negeri / Swasta</h3>
            <div class="number">4 / 20</div>
            <i class="fa-solid fa-scale-balanced"></i>
        </div>
        <div class="card card-orange">
            <h3>Total Penerima</h3>
            <div class="number">850</div>
            <i class="fa-solid fa-users"></i>
        </div>
    </div>

    <div class="action-bar">
        <div class="filter-group">
            <input type="text" id="searchInput" placeholder="Cari Nama Kampus..." style="flex: 2;">
            <select id="filterType" style="flex: 1;">
                <option value="all">Semua Tipe</option>
                <option>Negeri</option>
                <option>Swasta</option>
            </select>
        </div>
        <a href="#" class="btn-add">
            <i class="fa-solid fa-plus"></i> Tambah PT Baru
        </a>
    </div>

    <table id="ptTable" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Perguruan Tinggi</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kuota Beasiswa</th>
                <th>Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr data-type="Negeri">
                <td>
                    <img src="../assets/img/untirta.png" alt="Logo" class="logo-pt" onerror="this.src='https://placehold.co/40x40/eee/999?text=PT'">
                    <strong>Univ. Sultan Ageng Tirtayasa</strong>
                </td>
                <td>Negeri</td>
                <td>Serang, Banten</td>
                <td>200</td>
                <td><span class="badge status-active">Aktif</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn-action btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>

            <tr data-type="Negeri">
                <td>
                    <img src="../assets/img/ipb.png" alt="Logo" class="logo-pt" onerror="this.src='https://placehold.co/40x40/eee/999?text=PT'">
                    <strong>IPB University</strong>
                </td>
                <td>Negeri</td>
                <td>Bogor, Jawa Barat</td>
                <td>150</td>
                <td><span class="badge status-active">Aktif</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn-action btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>

            <tr data-type="Swasta">
                <td>
                    <img src="../assets/img/sgu.png" alt="Logo" class="logo-pt" onerror="this.src='https://placehold.co/40x40/eee/999?text=PT'">
                    <strong>Swiss German University</strong>
                </td>
                <td>Swasta</td>
                <td>Tangerang, Banten</td>
                <td>80</td>
                <td><span class="badge status-inactive">Non-Aktif</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn-action btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const filterType = document.getElementById('filterType');
    const table = document.getElementById('ptTable');
    const trs = table.getElementsByTagName('tr');

    function filterTable() {
        const typeVal = filterType.value;
        const searchVal = searchInput.value.toLowerCase();

        for (let i = 1; i < trs.length; i++) {
            let tr = trs[i];
            let typeAttr = tr.getAttribute('data-type');
            let text = tr.innerText.toLowerCase();

            let typeMatch = (typeVal === 'all') || (typeAttr === typeVal);
            let searchMatch = text.includes(searchVal);

            if (typeMatch && searchMatch) {
                tr.style.display = '';
            } else {
                tr.style.display = 'none';
            }
        }
    }

    searchInput.addEventListener('keyup', filterTable);
    filterType.addEventListener('change', filterTable);
</script>