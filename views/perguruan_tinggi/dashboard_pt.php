<?php include '../partials/sidebar_pt.php'; ?>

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

    /* --- CONTENT AREA TRANSITION (FIXED) --- */
    #contentPT {
        margin-left: 260px; /* Lebar default */
        padding: 40px;
        min-height: 100vh;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
        
        /* TRANSISI PENTING */
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Class ini akan ditambahkan oleh JS Sidebar */
    #contentPT.expanded {
        margin-left: 80px; /* Margin saat sidebar kecil */
    }

    /* --- TYPOGRAPHY --- */
    h1, h2 {
        color: #4B00D1 !important;
        font-weight: 700 !important;
        position: relative;
        display: inline-block;
    }

    h1::after, h2::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: #9A00FF;
        border-radius: 2px;
        margin-top: 5px;
        margin-bottom: 10px;
    }

    h1 { font-size: 2rem !important; }
    h2 { font-size: 1.5rem !important; margin-bottom: 20px !important; }
    p { color: #666 !important; font-size: 1rem !important; }

    /* --- STATISTIK CARDS --- */
    div[style*="display:flex"] > div {
        background: #FFFFFF !important;
        border-radius: 20px !important;
        padding: 30px !important;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05) !important;
        border: 1px solid rgba(0,0,0,0.02);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    div[style*="display:flex"] > div:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(75, 0, 209, 0.15) !important;
    }

    div[style*="display:flex"] > div h3 {
        color: #555 !important;
        font-size: 0.9rem !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px !important;
    }

    div[style*="display:flex"] > div p {
        color: #4B00D1 !important;
        font-size: 2rem !important;
        margin-top: 5px !important;
    }

    /* Icons */
    div[style*="display:flex"] > div:nth-child(1) { border-left: 5px solid #0369a1; }
    div[style*="display:flex"] > div:nth-child(1) h3::before {
        content: '\f51e'; font-family: "Font Awesome 6 Free"; font-weight: 900;
        font-size: 24px; color: #0369a1; display: block; margin-bottom: 10px;
    }

    div[style*="display:flex"] > div:nth-child(2) { border-left: 5px solid #b45309; }
    div[style*="display:flex"] > div:nth-child(2) h3::before {
        content: '\f0c0'; font-family: "Font Awesome 6 Free"; font-weight: 900;
        font-size: 24px; color: #b45309; display: block; margin-bottom: 10px;
    }

    div[style*="display:flex"] > div:nth-child(3) { border-left: 5px solid #15803d; }
    div[style*="display:flex"] > div:nth-child(3) h3::before {
        content: '\f500'; font-family: "Font Awesome 6 Free"; font-weight: 900;
        font-size: 24px; color: #15803d; display: block; margin-bottom: 10px;
    }

    /* --- CHART SECTION --- */
    div[style*="margin-top:35px"] {
        background: #FFFFFF !important;
        border-radius: 20px !important;
        padding: 30px !important;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05) !important;
        width: 100% !important;
        box-sizing: border-box;
    }

    div[style*="background:#f1f5f9"] {
        background: #F3E5F5 !important;
        border: 2px dashed #D1C4E9 !important;
        color: #4B00D1 !important;
        font-weight: 600;
    }

    /* --- TABLE STYLING --- */
    table {
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        margin-top: 20px !important;
    }

    tr[style*="background:#1e293b"] { background: #4B00D1 !important; }
    
    th {
        color: #FFF !important;
        padding: 15px !important;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        border: none;
    }

    td {
        padding: 15px !important;
        border-bottom: 1px solid #F0F0F0;
        color: #555;
    }

    tr[style*="background:#f8fafc"] { background: #F9F9FC !important; }
    tr[style*="background:#ffffff"] { background: #FFFFFF !important; }

    tr:not(:first-child):hover td {
        background-color: #F0E6FF !important;
        color: #4B00D1 !important;
    }

    /* --- PROGRESS BARS --- */
    div[style*="margin-top:40px"] {
        background: #FFFFFF !important;
        border-radius: 20px !important;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05) !important;
        padding: 30px !important;
        width: 100% !important;
        box-sizing: border-box;
    }

    div[style*="height:15px"] {
        background: #E1BEE7 !important;
        border-radius: 10px !important;
        overflow: hidden;
    }

    div[style*="background:#0284c7"] { background: linear-gradient(90deg, #0284c7, #38bdf8) !important; }
    div[style*="background:#16a34a"] { background: linear-gradient(90deg, #16a34a, #4ade80) !important; }
    div[style*="background:#f97316"] { background: linear-gradient(90deg, #f97316, #fbbf24) !important; }

    @media (max-width: 768px) {
        #contentPT { margin-left: 0; width: 100%; padding: 20px; }
    }
</style>

<div id="contentPT">

    <h1 style="margin-bottom:10px;">Selamat Datang, Admin Perguruan Tinggi</h1>
    <p style="color:#555; margin-bottom:25px;">
        Panel monitoring data mahasiswa dan penyaluran beasiswa kampus Anda.
    </p>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">
        <div style="flex:1; min-width:250px;">
            <h3 style="margin:0;">Dana Terserap</h3>
            <p style="font-weight:bold;">Rp 850.000.000</p>
        </div>
        <div style="flex:1; min-width:250px;">
            <h3 style="margin:0;">Total Mahasiswa Pendaftar</h3>
            <p style="font-weight:bold;">412 Mahasiswa</p>
        </div>
        <div style="flex:1; min-width:250px;">
            <h3 style="margin:0;">Total Mahasiswa Penerima</h3>
            <p style="font-weight:bold;">276 Mahasiswa</p>
        </div>
    </div>

    <div style="margin-top:35px;">
        <h2 style="margin:0 0 15px 0;">Tren Pendaftaran Beasiswa (Tahun 2020 - 2025)</h2>
        <div style="width:100%; height:300px; background:#f1f5f9;">
            
            (Grafik Tren — Akan Diisi Chart Sungguhan Nanti)
        </div>
    </div>

    <div style="margin-top:35px;">
        <h2>Keterangan Penerima per Tahun</h2>
        <table style="border-collapse:collapse; width:95%; margin-top:15px;">
            <tr style="background:#1e293b; color:white;">
                <th style="padding:12px;">Tahun</th>
                <th style="padding:12px;">Mahasiswa Baru</th>
                <th style="padding:12px;">On Going</th>
                <th style="padding:12px;">Skripsi</th>
                <th style="padding:12px;">Total</th>
            </tr>
            <tr style="background:#f8fafc;">
                <td style="padding:10px;">2025</td>
                <td style="padding:10px;">120</td>
                <td style="padding:10px;">145</td>
                <td style="padding:10px;">35</td>
                <td style="padding:10px; font-weight:bold;">300</td>
            </tr>
            <tr style="background:#ffffff;">
                <td style="padding:10px;">2024</td>
                <td style="padding:10px;">95</td>
                <td style="padding:10px;">130</td>
                <td style="padding:10px;">28</td>
                <td style="padding:10px; font-weight:bold;">253</td>
            </tr>
        </table>
    </div>

    <div style="margin-top:40px;">
        <h2 style="margin:0 0 10px 0;">Persentase Penyaluran Dana</h2>
        <p style="margin:8px 0;">Mahasiswa Baru — 40%</p>
        <div style="height:15px; background:#e2e8f0; border-radius:8px;">
            <div style="height:100%; width:40%; background:#0284c7; border-radius:8px;"></div>
        </div>
        <p style="margin:8px 0; margin-top:20px;">On Going — 45%</p>
        <div style="height:15px; background:#e2e8f0; border-radius:8px;">
            <div style="height:100%; width:45%; background:#16a34a; border-radius:8px;"></div>
        </div>
        <p style="margin:8px 0; margin-top:20px;">Skripsi — 15%</p>
        <div style="height:15px; background:#e2e8f0; border-radius:8px;">
            <div style="height:100%; width:15%; background:#f97316; border-radius:8px;"></div>
        </div>
    </div>

</div>