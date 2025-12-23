<?php include '../partials/sidebar_mahasiswa.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    /* --- GLOBAL THEME --- */
    body {
        font-family: 'Poppins', sans-serif;
        background: #F3E5F5;
        margin: 0;
        overflow-x: hidden;
    }

    /* --- CONTENT AREA --- */
    .content {
        margin-left: 260px;
        padding: 40px;
        min-height: 100vh;
        transition: margin-left 0.4s ease;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
    }
    .content.expanded { margin-left: 80px; }

    /* --- TYPOGRAPHY --- */
    h1 {
        color: #4B00D1;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 30px;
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

    /* --- STYLING LIST PANDUAN (STEP CARDS) --- */
    ol {
        list-style: none; /* Hilangkan angka bawaan jelek */
        counter-reset: step-counter; /* Siapkan penghitung CSS */
        padding: 0;
        max-width: 800px; /* Batasi lebar agar enak dibaca */
    }

    li {
        position: relative;
        background: #FFFFFF;
        padding: 25px 30px 25px 90px; /* Padding kiri besar untuk tempat angka */
        margin-bottom: 20px;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.05);
        color: #555;
        font-size: 1.1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.02);
    }

    /* Efek Hover Kartu */
    li:hover {
        transform: translateX(10px); /* Geser kanan sedikit */
        box-shadow: 0 10px 25px rgba(75, 0, 209, 0.15);
        border-color: #F0E6FF;
    }

    /* --- ANGKA LIST CUSTOM (BUBBLE NUMBER) --- */
    li::before {
        counter-increment: step-counter;
        content: counter(step-counter); /* Ambil angka urutan */
        
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%); /* Tengah vertikal */
        
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #4B00D1, #9A00FF); /* Gradient Ungu */
        color: white;
        border-radius: 50%;
        text-align: center;
        line-height: 50px;
        font-weight: 700;
        font-size: 1.2rem;
        box-shadow: 0 4px 10px rgba(75, 0, 209, 0.3);
        transition: transform 0.3s ease;
    }

    /* Efek Hover pada Angka */
    li:hover::before {
        transform: translateY(-50%) scale(1.1); /* Membesar sedikit */
        background: linear-gradient(135deg, #5800e1, #aa33ff);
    }

    /* Tambahkan panah dekorasi di kanan */
    li::after {
        content: '\f054'; /* Icon Chevron Right FontAwesome */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 25px;
        top: 50%;
        transform: translateY(-50%);
        color: #E1BEE7;
        font-size: 1rem;
        transition: color 0.3s, right 0.3s;
    }

    li:hover::after {
        color: #9A00FF;
        right: 20px; /* Panah bergerak */
    }

    /* Responsive */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; padding: 20px; }
        .content.expanded { margin-left: 0; }
        li { padding: 20px 20px 20px 70px; font-size: 1rem; }
        li::before { width: 40px; height: 40px; line-height: 40px; font-size: 1rem; left: 15px; }
    }

</style>

<div id="content" class="content">
    <h1>Panduan Beasiswa</h1>

    <ol>
        <li>Lengkapi biodata diri dengan data yang valid dan terbaru.</li>
        <li>Ajukan pendaftaran beasiswa sesuai ketentuan pada menu Pendaftaran.</li>
        <li>Upload dokumen yang diperlukan (KTP, KTM, Transkrip, dll).</li>
        <li>Cek status secara berkala pada Dashboard atau menu Pengumuman.</li>
    </ol>
</div>