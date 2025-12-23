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

    /* --- SUMMARY CARDS --- */
    .summary-box {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .card-info {
        flex: 1;
        min-width: 250px;
        background: #FFFFFF;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        border: 1px solid rgba(0,0,0,0.02);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s;
    }

    .card-info:hover { transform: translateY(-5px); }

    .card-info h3 {
        font-size: 0.9rem;
        color: #555;
        text-transform: uppercase;
        margin: 0 0 10px 0;
    }

    .card-info .value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #4B00D1;
    }

    /* Ikon Background Kartu */
    .card-info i {
        position: absolute;
        right: 20px;
        bottom: 20px;
        font-size: 3rem;
        opacity: 0.1;
        color: #4B00D1;
    }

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

    /* Kolom Nominal Bold */
    td:nth-child(5) { font-weight: 700; color: #333; }

    /* Status Badge */
    .status-cair { color: #15803d; font-weight: 600; background: #dcfce7; padding: 5px 10px; border-radius: 50px; font-size: 0.8rem; }
    .status-pending { color: #b45309; font-weight: 600; background: #fef3c7; padding: 5px 10px; border-radius: 50px; font-size: 0.8rem; }

    /* --- ACTION BUTTONS --- */
    .btn-detail {
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .btn-detail:hover { transform: scale(1.05); }

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
        .summary-box { flex-direction: column; }
    }

</style>

<div id="contentAdmin">
    <h1>Penerima Beasiswa</h1>
    <p>Daftar mahasiswa yang telah ditetapkan sebagai penerima beasiswa dan status pencairan dananya.</p>

    <div class="summary-box">
        <div class="card-info">
            <h3>Total Dana Tersalurkan</h3>
            <div class="value">Rp 850.000.000</div>
            <i class="fa-solid fa-sack-dollar"></i>
        </div>
        <div class="card-info">
            <h3>Total Penerima</h3>
            <div class="value">120 Mahasiswa</div>
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="card-info">
            <h3>Pencairan Selesai</h3>
            <div class="value">95 Mahasiswa</div>
            <i class="fa-solid fa-check-double"></i>
        </div>
    </div>

    <div class="filter-container">
        <input type="text" id="searchInput" placeholder="Cari Nama / NIM..." style="flex: 1; min-width: 200px;">
        
        <select id="filterTahun" style="min-width: 150px;">
            <option value="all">Semua Tahun</option>
            <option>2025</option>
            <option>2024</option>
        </select>

        <select id="filterStatus" style="min-width: 150px;">
            <option value="all">Semua Status</option>
            <option value="cair">Sudah Cair</option>
            <option value="pending">Proses Transfer</option>
        </select>
    </div>

    <table id="penerimaTable" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Perguruan Tinggi</th>
                <th>Prodi</th>
                <th>Nominal</th>
                <th>Bank</th>
                <th>Status Pencairan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr data-status="cair">
                <td>Siti Aminah</td>
                <td>20210124</td>
                <td>UNTIRTA</td>
                <td>Manajemen</td>
                <td>Rp 7.500.000</td>
                <td>BJB</td>
                <td><span class="status-cair">Sudah Cair</span></td>
                <td><button class="btn-detail"><i class="fa-solid fa-eye"></i> Detail</button></td>
            </tr>

            <tr data-status="pending">
                <td>Budi Santoso</td>
                <td>20210125</td>
                <td>IPB University</td>
                <td>Agribisnis</td>
                <td>Rp 10.000.000</td>
                <td>BRI</td>
                <td><span class="status-pending">Proses Transfer</span></td>
                <td><button class="btn-detail"><i class="fa-solid fa-eye"></i> Detail</button></td>
            </tr>

            <tr data-status="cair">
                <td>Rina Kartika</td>
                <td>20210130</td>
                <td>Swiss German Univ</td>
                <td>Teknik Kimia</td>
                <td>Rp 7.500.000</td>
                <td>BJB</td>
                <td><span class="status-cair">Sudah Cair</span></td>
                <td><button class="btn-detail"><i class="fa-solid fa-eye"></i> Detail</button></td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const table = document.getElementById('penerimaTable');
    const trs = table.getElementsByTagName('tr');

    function filterTable() {
        const statusVal = filterStatus.value;
        const searchVal = searchInput.value.toLowerCase();

        for (let i = 1; i < trs.length; i++) {
            let tr = trs[i];
            let statusAttr = tr.getAttribute('data-status'); // Ambil data status dari attribute tr
            let text = tr.innerText.toLowerCase();

            let statusMatch = (statusVal === 'all') || (statusAttr === statusVal);
            let searchMatch = text.includes(searchVal);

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