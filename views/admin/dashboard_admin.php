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
        margin-left: 260px; /* Default margin (sesuai inline style asli) */
        padding: 40px !important; /* Padding lebih lega */
        min-height: 100vh;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
        
        /* TRANSISI HALUS SAAT MINIMIZE */
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Class ini ditambahkan oleh JS Sidebar saat tombol toggle diklik */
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

    p { color: #666 !important; font-size: 1rem !important; }

    /* --- CARDS STYLING (Override Inline) --- */
    
    /* Target div kotak putih */
    div[style*="background:white"] {
        background: #FFFFFF !important;
        border-radius: 20px !important;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05) !important;
        border: 1px solid rgba(0,0,0,0.02) !important;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    div[style*="background:white"]:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(75, 0, 209, 0.15) !important;
    }

    /* Styling Judul H3 di dalam Card */
    div[style*="background:white"] h3 {
        color: #555 !important;
        font-size: 0.9rem !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 0 !important;
        margin-bottom: 15px !important;
    }

    /* Styling Angka P di dalam Card */
    div[style*="background:white"] p[style*="font-weight:bold"] {
        color: #4B00D1 !important; /* Angka jadi Ungu */
        font-size: 2.2rem !important;
        margin: 0 !important;
    }

    /* --- ADDING ICONS TO TOP STATS CARDS --- */
    
    /* Kartu 1: Dana */
    div[style*="display:flex; gap:20px"] > div:nth-child(1) { border-left: 5px solid #0369a1; }
    div[style*="display:flex; gap:20px"] > div:nth-child(1) h3::before {
        content: '\f51e'; font-family: "Font Awesome 6 Free"; font-weight: 900;
        font-size: 24px; color: #0369a1; display: block; margin-bottom: 10px;
    }

    /* Kartu 2: Pendaftar */
    div[style*="display:flex; gap:20px"] > div:nth-child(2) { border-left: 5px solid #b45309; }
    div[style*="display:flex; gap:20px"] > div:nth-child(2) h3::before {
        content: '\f0c0'; font-family: "Font Awesome 6 Free"; font-weight: 900;
        font-size: 24px; color: #b45309; display: block; margin-bottom: 10px;
    }

    /* Kartu 3: Penerima */
    div[style*="display:flex; gap:20px"] > div:nth-child(3) { border-left: 5px solid #15803d; }
    div[style*="display:flex; gap:20px"] > div:nth-child(3) h3::before {
        content: '\f500'; font-family: "Font Awesome 6 Free"; font-weight: 900;
        font-size: 24px; color: #15803d; display: block; margin-bottom: 10px;
    }

    /* --- CHART SECTION --- */
    div[style*="background:#e2e8f0"] {
        background: #F3E5F5 !important; /* Ungu Muda */
        border: 2px dashed #D1C4E9 !important;
        color: #4B00D1;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* --- BOTTOM SECTION (Status & Persentase) --- */
    
    /* Status List Text */
    div[style*="margin-top:40px; display:flex"] p {
        margin-bottom: 8px !important;
        font-weight: 500;
    }
    
    /* Highlight Tahun */
    div[style*="margin-top:40px; display:flex"] b {
        color: #4B00D1;
        background: #E1BEE7;
        padding: 2px 8px;
        border-radius: 4px;
    }

    /* Progress Bar Container */
    div[style*="background:#e5e7eb"] {
        background: #E1BEE7 !important;
        height: 15px !important;
        overflow: hidden;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
    }

    /* Progress Bar Fill (Override Green to Purple Gradient) */
    div[style*="background:#10b981"] {
        background: linear-gradient(90deg, #4B00D1, #9A00FF) !important;
        border-radius: 10px !important;
        box-shadow: 0 0 10px rgba(154, 0, 255, 0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        div[style*="display:flex"] { flex-direction: column; }
    }

</style>

<div id="contentAdmin" style="margin-left:260px; padding:20px;">
    <h1>Dashboard Admin / Kesra</h1>
    <p>Selamat datang di panel administrator sistem beasiswa.</p>

    <div style="display:flex; gap:20px; margin-top:20px;">

        <div style="flex:1; background:white; padding:20px; border-radius:10px; box-shadow:0px 2px 5px #ccc;">
            <h3>Total Dana Terserap</h3>
            <p style="font-size:28px; font-weight:bold;">Rp 1.240.000.000</p>
        </div>

        <div style="flex:1; background:white; padding:20px; border-radius:10px; box-shadow:0px 2px 5px #ccc;">
            <h3>Total Pendaftar</h3>
            <p style="font-size:28px; font-weight:bold;">320 Mahasiswa</p>
        </div>

        <div style="flex:1; background:white; padding:20px; border-radius:10px; box-shadow:0px 2px 5px #ccc;">
            <h3>Total Penerima</h3>
            <p style="font-size:28px; font-weight:bold;">120 Mahasiswa</p>
        </div>

    </div>

    <div style="margin-top:40px; background:white; padding:20px; border-radius:10px; box-shadow:0px 2px 5px #ccc;">
        <h3>Grafik Tren Penyaluran Dana</h3>
        
        <div style="width:100%; height:300px; background:#e2e8f0; border-radius:8px;">(Grafik di sini)</div>
    </div>

    <div style="margin-top:40px; display:flex; gap:20px;">

        <div style="flex:1; background:white; padding:20px; border-radius:10px; box-shadow:0px 2px 5px #ccc;">
            <h3>Status Mahasiswa</h3>
            <p>Tahun berjalan: <b>2025</b></p>
            <p>MABA: 240</p>
            <p>On-Going: 150</p>
            <p>Skripsi: 70</p>
        </div>

        <div style="flex:1; background:white; padding:20px; border-radius:10px; box-shadow:0px 2px 5px #ccc;">
            <h3>Persentase Penyaluran</h3>
            <div style="background:#e5e7eb; width:100%; height:25px; border-radius:10px;">
                <div style="width:75%; height:25px; background:#10b981; border-radius:10px;"></div>
            </div>
            <p style="margin-top: 10px;">75% dana telah disalurkan.</p>
        </div>

    </div>
</div>