<?php include '../partials/sidebar_mahasiswa.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    /* --- GLOBAL SETTINGS --- */
    body {
        font-family: 'Poppins', sans-serif;
        background: #F3E5F5; /* Background Ungu Muda Halus */
        margin: 0;
        overflow-x: hidden;
    }

    /* --- CONTENT AREA LOGIC --- */
    /* Area ini harus sinkron dengan logika sidebar yang dibuat sebelumnya */
    .content {
        margin-left: 260px; /* Lebar default sidebar */
        padding: 40px;
        min-height: 100vh;
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        background: #F8F9FA; /* Sedikit lebih terang dari body luar */
        border-top-left-radius: 30px; /* Lengkungan modern di pojok kiri atas */
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
    }

    /* Saat sidebar diminimize (class .expanded ditambahkan via JS sidebar) */
    .content.expanded {
        margin-left: 80px;
    }

    /* --- HEADINGS --- */
    h1 {
        color: #4B00D1; /* Primary Purple */
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }

    /* Garis bawah dekoratif pada H1 */
    h1::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: #9A00FF;
        border-radius: 2px;
        margin-top: 5px;
    }

    /* Subtitle */
    h1 + p {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 40px;
    }

    /* --- DASHBOARD CARDS STYLING --- */
    /* Target Container Flex */
    .content > div {
        gap: 30px !important; /* Perlebar jarak antar kartu */
    }

    /* Target Individual Cards (Override inline styles) */
    .content > div > div {
        background: #FFFFFF !important; /* Timpa warna background bawaan jadi putih bersih */
        border-radius: 20px !important;
        padding: 30px !important;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05); /* Shadow Ungu Halus */
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.03);
        flex: 1; /* Agar lebar kartu seragam mengisi ruang */
        min-width: 280px; /* Agar responsif di layar kecil */
        position: relative;
        overflow: hidden;
    }

    /* Efek Hover Card */
    .content > div > div:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(75, 0, 209, 0.15);
    }

    /* --- CARD SPECIFIC COLORS & ICONS --- */
    /* Kita gunakan nth-child untuk menargetkan kartu 1, 2, dan 3 */

    /* KARTU 1: Status Pendaftaran (Biru) */
    .content > div > div:nth-child(1) {
        border-left: 6px solid #0284c7;
    }
    /* Menambahkan Icon Clipboard via CSS */
    .content > div > div:nth-child(1) h3::before {
        content: '\f46d'; /* Icon Clipboard List */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        color: #0284c7;
        font-size: 24px;
        display: block;
        margin-bottom: 15px;
    }

    /* KARTU 2: Jenis Beasiswa (Kuning) */
    .content > div > div:nth-child(2) {
        border-left: 6px solid #ca8a04;
    }
    /* Menambahkan Icon Medal/Award via CSS */
    .content > div > div:nth-child(2) h3::before {
        content: '\f5a2'; /* Icon Medal */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        color: #ca8a04;
        font-size: 24px;
        display: block;
        margin-bottom: 15px;
    }

    /* KARTU 3: Universitas (Hijau) */
    .content > div > div:nth-child(3) {
        border-left: 6px solid #16a34a;
    }
    /* Menambahkan Icon University via CSS */
    .content > div > div:nth-child(3) h3::before {
        content: '\f19c'; /* Icon Building Columns */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        color: #16a34a;
        font-size: 24px;
        display: block;
        margin-bottom: 15px;
    }

    /* --- TEXT STYLING INSIDE CARDS --- */
    .content > div > div h3 {
        color: #444;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 0;
        margin-bottom: 10px;
        opacity: 0.8;
    }

    /* Target nilai (Status/Univ) - Override inline style font size */
    .content > div > div p {
        font-size: 1.5rem !important; /* Sedikit dikecilkan agar elegan */
        margin: 0;
    }
    
    /* Dekorasi Background Circle Transparan di pojok kanan kartu */
    .content > div > div::after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        background: rgba(0,0,0,0.03);
        border-radius: 50%;
        bottom: -30px;
        right: -30px;
        z-index: 0;
    }

    /* Responsive Mobile */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; box-sizing: border-box; }
        .content.expanded { margin-left: 0; }
        .content > div { flex-direction: column; }
    }

</style>

<div class="content" id="content">

    <h1>Dashboard Mahasiswa</h1>
    <p>Selamat datang di Sistem Informasi Beasiswa Tangerang Gemilang.</p>

    <div style="display:flex; gap:20px; margin-top:30px; flex-wrap:wrap;">

        <div style="background:#f0f9ff; padding:20px; border-radius:8px; width:250px;">
            <h3>Status Pendaftaran</h3>
            <p style="font-size:20px; font-weight:bold; color:#0284c7;">Belum Mengajukan</p>
        </div>

        <div style="background:#fef9c3; padding:20px; border-radius:8px; width:250px;">
            <h3>Jenis Beasiswa</h3>
            <p style="font-size:20px; font-weight:bold; color:#ca8a04;">-</p>
        </div>

        <div style="background:#dcfce7; padding:20px; border-radius:8px; width:250px;">
            <h3>Universitas Tujuan</h3>
            <p style="font-size:20px; font-weight:bold; color:#16a34a;">-</p>
        </div>

    </div>

</div>