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

    .card-red { border-left-color: #ef4444; }
    .card-red i { color: #ef4444; }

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

    input[type="text"], input[type="date"], select {
        padding: 12px 15px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 10px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        outline: none;
        transition: all 0.3s;
        min-width: 150px;
    }

    input:focus, select:focus {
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
        font-size: 0.8rem;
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

    /* Time Column */
    td:first-child { font-family: monospace; font-weight: 600; color: #4B00D1; }

    /* Action Badges */
    .badge { padding: 5px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; display: inline-block; }
    
    .act-login { background: #F3E5F5; color: #9A00FF; border: 1px solid #E1BEE7; }
    .act-create { background: #ecfdf5; color: #047857; border: 1px solid #6ee7b7; } /* Insert */
    .act-update { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; } /* Edit */
    .act-delete { background: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5; } /* Hapus */

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
        .stats-box { flex-direction: column; }
    }

</style>

<div id="contentAdmin">
    <h1>Log Aktivitas</h1>
    <p>Catatan riwayat aktivitas seluruh pengguna dalam sistem (Audit Trail).</p>

    <div class="stats-box">
        <div class="card card-purple">
            <h3>Total Aktivitas</h3>
            <div class="number">12,450</div>
            <i class="fa-solid fa-list-ol"></i>
        </div>
        <div class="card card-blue">
            <h3>Hari Ini</h3>
            <div class="number">145</div>
            <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div class="card card-red">
            <h3>Login Gagal</h3>
            <div class="number">3</div>
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
    </div>

    <div class="filter-container">
        <input type="text" id="searchInput" placeholder="Cari User / Aktivitas..." style="flex: 2; min-width: 200px;">
        
        <select id="filterRole" style="flex: 1;">
            <option value="all">Semua Role</option>
            <option>Admin</option>
            <option>Mahasiswa</option>
            <option>Perguruan Tinggi</option>
        </select>

        <input type="date" style="flex: 1;">
    </div>

    <table id="logTable" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Role</th>
                <th>Tipe Aksi</th>
                <th>Deskripsi Aktivitas</th>
                <th>IP Address</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>2025-02-12 10:45:20</td>
                <td><strong>admin_kesra</strong></td>
                <td>Admin</td>
                <td><span class="badge act-update">Update</span></td>
                <td>Verifikasi berkas mahasiswa NIM 20210123</td>
                <td>192.168.1.10</td>
            </tr>

            <tr>
                <td>2025-02-12 10:30:15</td>
                <td><strong>untirta_admin</strong></td>
                <td>Perguruan Tinggi</td>
                <td><span class="badge act-login">Login</span></td>
                <td>Login berhasil ke dashboard PT</td>
                <td>202.15.10.55</td>
            </tr>

            <tr>
                <td>2025-02-12 09:15:00</td>
                <td><strong>budi_santoso</strong></td>
                <td>Mahasiswa</td>
                <td><span class="badge act-create">Upload</span></td>
                <td>Mengunggah berkas LPJ (lpj_budi.pdf)</td>
                <td>36.75.20.11</td>
            </tr>

            <tr>
                <td>2025-02-11 16:20:05</td>
                <td><strong>admin_it</strong></td>
                <td>Admin</td>
                <td><span class="badge act-delete">Delete</span></td>
                <td>Menghapus data berita ID #45</td>
                <td>192.168.1.12</td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('logTable');
    const trs = table.getElementsByTagName('tr');

    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        for (let i = 1; i < trs.length; i++) {
            let tr = trs[i];
            let text = tr.innerText.toLowerCase();
            tr.style.display = text.includes(filter) ? '' : 'none';
        }
    });
</script>