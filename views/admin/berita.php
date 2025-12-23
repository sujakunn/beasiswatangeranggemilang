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

    /* --- ACTION & FILTER BAR --- */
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

    /* Add Button */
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

    /* Thumbnail Image */
    .news-thumb {
        width: 60px;
        height: 40px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #eee;
    }

    /* Badges */
    .badge { padding: 5px 10px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
    .status-published { background: #ecfdf5; color: #047857; border: 1px solid #6ee7b7; }
    .status-draft { background: #f3f4f6; color: #4b5563; border: 1px solid #d1d5db; }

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
    .btn-view { background: #3b82f6; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3); }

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
    <h1>Manajemen Berita</h1>
    <p>Kelola konten berita, pengumuman, dan artikel informasi beasiswa.</p>

    <div class="stats-box">
        <div class="card card-purple">
            <h3>Total Berita</h3>
            <div class="number">24</div>
            <i class="fa-solid fa-newspaper"></i>
        </div>
        <div class="card card-green">
            <h3>Published</h3>
            <div class="number">18</div>
            <i class="fa-solid fa-check-circle"></i>
        </div>
        <div class="card card-orange">
            <h3>Draft / Arsip</h3>
            <div class="number">6</div>
            <i class="fa-solid fa-pen-ruler"></i>
        </div>
    </div>

    <div class="action-bar">
        <div class="filter-group">
            <input type="text" id="searchInput" placeholder="Cari Judul Berita..." style="flex: 2;">
            <select id="filterStatus" style="flex: 1;">
                <option value="all">Semua Status</option>
                <option value="Published">Published</option>
                <option value="Draft">Draft</option>
            </select>
        </div>
        <a href="#" class="btn-add">
            <i class="fa-solid fa-pen-to-square"></i> Buat Berita Baru
        </a>
    </div>

    <table id="newsTable" width="100%" cellpadding="10">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Judul Berita</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Penulis</th>
                <th>Status</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr data-status="Published">
                <td><img src="https://placehold.co/100x60/EEE/9A00FF?text=News" class="news-thumb"></td>
                <td><strong>Pembukaan Beasiswa Batch 2</strong></td>
                <td>Pengumuman</td>
                <td>10 Feb 2025</td>
                <td>Admin Kesra</td>
                <td><span class="badge status-published">Published</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-view" title="Lihat"><i class="fa-solid fa-eye"></i></button>
                    <button class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn-action btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>

            <tr data-status="Published">
                <td><img src="https://placehold.co/100x60/EEE/9A00FF?text=News" class="news-thumb"></td>
                <td><strong>Sosialisasi Kampus Merdeka</strong></td>
                <td>Kegiatan</td>
                <td>05 Feb 2025</td>
                <td>Admin IT</td>
                <td><span class="badge status-published">Published</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-view" title="Lihat"><i class="fa-solid fa-eye"></i></button>
                    <button class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn-action btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>

            <tr data-status="Draft">
                <td><img src="https://placehold.co/100x60/eee/ccc?text=Draft" class="news-thumb"></td>
                <td><strong>Tips Lolos Wawancara</strong></td>
                <td>Artikel</td>
                <td>-</td>
                <td>Admin Kesra</td>
                <td><span class="badge status-draft">Draft</span></td>
                <td style="text-align: center;">
                    <button class="btn-action btn-view" title="Lihat"><i class="fa-solid fa-eye"></i></button>
                    <button class="btn-action btn-edit" title="Edit"><i class="fa-solid fa-pen"></i></button>
                    <button class="btn-action btn-delete" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                </td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const table = document.getElementById('newsTable');
    const trs = table.getElementsByTagName('tr');

    function filterTable() {
        const statusVal = filterStatus.value;
        const searchVal = searchInput.value.toLowerCase();

        for (let i = 1; i < trs.length; i++) {
            let tr = trs[i];
            let statusAttr = tr.getAttribute('data-status');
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