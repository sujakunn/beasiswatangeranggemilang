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

    /* --- CONTENT AREA TRANSITION --- */
    #contentAdmin {
        margin-left: 260px; /* Default Sidebar */
        padding: 40px !important;
        min-height: 100vh;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
        
        /* Transisi Halus */
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Class untuk Maximize (Ditambahkan JS Sidebar) */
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

    /* --- SEARCH INPUT STYLING --- */
    input[type="text"] {
        /* Override Inline Style */
        width: 100% !important; 
        max-width: 400px; /* Batasi lebar agar tidak terlalu panjang */
        padding: 12px 20px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 50px !important; /* Bentuk Kapsul */
        background: #FFFFFF !important;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        outline: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.05);
        margin-bottom: 30px !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%239A00FF' d='M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0s208 93.1 208 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 18px;
    }

    input[type="text"]:focus {
        border-color: #9A00FF !important;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* --- TABLE STYLING --- */
    table {
        width: 100% !important;
        border-collapse: separate !important; /* Agar border radius jalan */
        border-spacing: 0;
        background: #FFFFFF;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none !important; /* Hilangkan border="1" bawaan HTML */
        margin-top: 10px;
    }

    /* Header Table */
    tr[style*="background:#f1f5f9"] {
        background: #4B00D1 !important; /* Ganti abu-abu jadi Ungu */
    }

    th {
        color: #FFFFFF !important;
        padding: 18px 20px !important;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        border: none !important;
        text-align: left;
        font-weight: 600;
    }

    /* Body Table */
    td {
        padding: 18px 20px !important;
        border-bottom: 1px solid #F0F0F0;
        color: #555;
        vertical-align: middle;
    }

    /* Zebra Striping & Hover */
    tr:not(:first-child):nth-child(even) { background-color: #F9F9FC; }
    
    tr:not(:first-child):hover td {
        background-color: #F0E6FF !important;
        color: #4B00D1 !important;
    }

    /* Kolom Status (Ke-4) */
    td:nth-child(4) {
        font-weight: 600;
        color: #f59e0b; /* Warna Kuning/Oranye untuk "Menunggu" */
    }

    /* --- ACTION BUTTON STYLING --- */
    button {
        background: linear-gradient(135deg, #4B00D1, #9A00FF) !important;
        color: white !important;
        border: none !important;
        padding: 8px 20px !important;
        border-radius: 50px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(75, 0, 209, 0.2);
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(75, 0, 209, 0.4);
        background: linear-gradient(135deg, #5800e1, #aa33ff) !important;
    }

    /* Responsive Table Wrapper */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
    }

</style>

<div id="contentAdmin" style="margin-left:260px; padding:20px;">
    
    <h1>Pendaftaran</h1>
    <p>Kelola pendaftaran beasiswa dari seluruh mahasiswa.</p>

    <input type="text" placeholder="Cari berdasarkan nama/NIM…" 
           style="padding:10px; width:300px; margin-bottom:20px;">

    <table border="1" width="100%" cellpadding="10">
        <tr style="background:#f1f5f9;">
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <tr>
            <td>Asep Ramdani</td>
            <td>20210123</td>
            <td>Informatika</td>
            <td>Menunggu Verifikasi</td>
            <td><button>Review</button></td>
        </tr>
        <tr>
            <td>Siti Aminah</td>
            <td>20210124</td>
            <td>Akuntansi</td>
            <td>Menunggu Verifikasi</td>
            <td><button>Review</button></td>
        </tr>
    </table>
</div>