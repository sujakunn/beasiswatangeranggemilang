<?php
session_start();
if(isset($_SESSION['role'])){
    if($_SESSION['role'] == 'admin') header('Location: views/dashboard_admin.php');
    if($_SESSION['role'] == 'mahasiswa') header('Location: views/dashboard_mahasiswa.php');
    if($_SESSION['role'] == 'pt') header('Location: views/dashboard_pt.php');
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include 'views/partials/navbar.php'; ?>

<div class="page-wrapper">


<style>
    /* --- ANIMASI BACKGROUND DINAMIS --- */
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* --- RESET & TYPOGRAPHY --- */
    body {
        font-family: 'Poppins', sans-serif;
        color: #444;
        background: linear-gradient(-45deg, #E1BEE7, #FFFFFF, #F3E5F5, #D1C4E9);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    h1, h2, h3 {
        color: #4B00D1;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    /* --- HERO SECTION --- */
    .hero-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
        margin-top: 40px;
        margin-bottom: 80px;
        flex-wrap: wrap;
    }

    .hero-left {
        flex: 1;
        min-width: 350px;
    }

    .hero-left h1 {
        font-size: 3rem;
        line-height: 1.2;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(75, 0, 209, 0.05);
    }

    .hero-left p {
        font-size: 1.2rem;
        color: #555;
        line-height: 1.8;
        margin-bottom: 30px;
        max-width: 90%;
    }

    /* --- TOMBOL --- */
    .btn-action {
        display: inline-block;
        padding: 14px 28px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        margin-right: 15px;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: #FFFFFF;
        box-shadow: 0 4px 15px rgba(154, 0, 255, 0.4);
    }

    .btn-primary-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(154, 0, 255, 0.6);
        color: #fff;
    }

    .btn-secondary-custom {
        background: #FFFFFF;
        color: #4B00D1;
        border: 2px solid #4B00D1;
    }

    .btn-secondary-custom:hover {
        background: #F0E6FF;
        transform: translateY(-3px);
    }

    /* --- PIMPINAN (NEW HOVER EFFECT) --- */
    .hero-right {
        flex: 1;
        display: flex;
        justify-content: center;
        gap: 30px;
        min-width: 350px;
    }

    .pimpinan-card {
        text-align: center;
        position: relative;
        cursor: pointer;
    }

    .img-wrapper {
        width: 300px;
        height: auto;
        border-radius: 20px;
        overflow: hidden; /* Penting untuk efek zoom inside */
        border: 4px solid #FFFFFF;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
        position: relative;
    }

    .pimpinan-img {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.5s ease; /* Smooth Zoom */
    }

    /* Hover State */
    .pimpinan-card:hover .img-wrapper {
        border-color: #9A00FF; /* Border berubah ungu cerah */
        box-shadow: 0 20px 50px rgba(154, 0, 255, 0.3); /* Shadow berpendar */
        transform: translateY(-10px);
    }

    .pimpinan-card:hover .pimpinan-img {
        transform: scale(1.1); /* Zoom in gambar */
    }

    .pimpinan-info {
        margin-top: 15px;
        transition: transform 0.3s;
    }

    .pimpinan-card:hover .pimpinan-info {
        transform: translateY(5px);
    }
    
    .pimpinan-name { font-weight: 700; font-size: 1.1rem; color: #4B00D1; }
    .pimpinan-role { font-size: 0.9rem; color: #777; }


    /* --- STAT BOXES --- */
    .stat-container {
        display: flex;
        gap: 25px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .stat-box {
        padding: 30px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.08);
        flex: 1;
        transition: transform 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(75, 0, 209, 0.15);
    }

    h2 {
        margin-top: 60px;
        font-size: 1.8rem;
        position: relative;
        display: inline-block;
    }
    
    h2::after {
        content: '';
        display: block;
        width: 50%;
        height: 4px;
        background: #9A00FF;
        border-radius: 2px;
        margin-top: 8px;
    }

    /* --- UNIVERSITAS (NEW: SPLIT COLUMNS & COLORS) --- */
    .univ-split-container {
        display: flex;
        gap: 40px;
        margin-top: 30px;
        align-items: center;
    }

    /* Kolom Kiri: Diagram Garis (Visual Bars) */
    .univ-chart-col {
        flex: 2; /* Mengambil 2/3 layar */
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    /* Kolom Kanan: Persentase (Cards) */
    .univ-legend-col {
        flex: 1; /* Mengambil 1/3 layar */
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    /* Item Baris Chart */
    .chart-item { margin-bottom: 20px; }
    .chart-label { display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 8px; color: #555; }
    
    .chart-track {
        height: 12px;
        background: #f0f0f0;
        border-radius: 20px;
        overflow: hidden;
    }
    
    .chart-fill { height: 100%; border-radius: 20px; transition: width 1s ease; }

    /* WARNA KHUSUS TIAP KAMPUS */
    .color-untirta { background: #4B00D1; } /* Ungu Utama */
    .color-ipb { background: #FF9800; }     /* Oranye */
    .color-sgu { background: #4CAF50; }     /* Hijau */
    .color-lain { background: #2196F3; }    /* Biru */

    /* Kotak Kecil di Kolom Kanan */
    .legend-card {
        background: #fff;
        padding: 15px 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03);
        border-left: 5px solid transparent;
        transition: transform 0.2s;
    }
    .legend-card:hover { transform: translateX(5px); }
    
    .legend-name { font-size: 0.9rem; font-weight: 600; color: #444; }
    .legend-value { font-size: 1.2rem; font-weight: 800; }

    /* Border color legend matches chart */
    .lc-untirta { border-left-color: #4B00D1; }
    .lc-ipb { border-left-color: #FF9800; }
    .lc-sgu { border-left-color: #4CAF50; }
    .lc-lain { border-left-color: #2196F3; }

    .text-untirta { color: #4B00D1; }
    .text-ipb { color: #FF9800; }
    .text-sgu { color: #4CAF50; }
    .text-lain { color: #2196F3; }


    /* --- PANDUAN (NEW: HORIZONTAL BOXES) --- */
    .panduan-container {
        display: flex;
        gap: 20px;
        margin-top: 30px;
        overflow-x: auto; /* Scroll jika layar kecil */
        padding-bottom: 20px; /* Ruang untuk shadow */
    }

    .panduan-box {
        flex: 1;
        min-width: 200px; /* Lebar minimum per kotak */
        background: #FFFFFF;
        padding: 30px 25px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border-top: 5px solid #E0E0E0; /* Default border */
        transition: all 0.3s ease;
        position: relative;
    }

    .panduan-box:hover {
        transform: translateY(-10px);
        border-top-color: #9A00FF;
        box-shadow: 0 20px 40px rgba(154, 0, 255, 0.15);
    }

    .step-number {
        background: #F0E6FF;
        color: #4B00D1;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.2rem;
        margin-bottom: 20px;
        transition: background 0.3s;
    }

    .panduan-box:hover .step-number {
        background: #4B00D1;
        color: #fff;
    }

    .panduan-text {
        font-size: 1rem;
        color: #555;
        line-height: 1.6;
    }
    .page-wrapper {
    padding: 0 40px;
    }


</style>

<div class="hero-wrapper">
    <div class="hero-left">
        <h1>Selamat Datang di<br>Sistem Informasi Beasiswa<br>Tangerang Gemilang</h1>
        <p>
            Layanan resmi beasiswa untuk mahasiswa di Kabupaten Tangerang. 
            Temukan informasi seleksi, panduan, dan statistik penerima beasiswa 
            secara transparan dan terintegrasi.
        </p>
        <div>
            <a href="auth/register.php" class="btn-action btn-primary-custom">Daftar Sekarang</a>
            <a href="#panduan" class="btn-action btn-secondary-custom">Lihat Panduan</a>
        </div>
    </div>

    <div class="hero-right">
        <div class="pimpinan-card">
            <a href="https://id.wikipedia.org/wiki/Maesyal_Rasyid" target="_blank">
                <div class="img-wrapper">
                    <img src="assets/img/bupati.png" alt="Bupati Tangerang" class="pimpinan-img">
                </div>
            </a>
            <div class="pimpinan-info">
                <div class="pimpinan-name">Maesyal Rasyid</div>
                <div class="pimpinan-role">Bupati Kabupaten Tangerang</div>
            </div>
        </div>

        <div class="pimpinan-card">
            <a href="https://id.wikipedia.org/wiki/Intan_Nurul_Hikmah" target="_blank">
                <div class="img-wrapper">
                    <img src="assets/img/wakil_bupati.png" alt="Wakil Bupati Tangerang" class="pimpinan-img">
                </div>
            </a>
            <div class="pimpinan-info">
                <div class="pimpinan-name">Intan Nurul Hikmah</div>
                <div class="pimpinan-role">Wakil Bupati Kabupaten Tangerang</div>
            </div>
        </div>
    </div>
</div>

<h2>Total Biaya Tersalurkan</h2>
<div class="stat-box" style="background: #4B00D1 !important; color: white;">
    <span style="color: white !important; font-weight: 800; font-size: 2.5rem; display:block;">Rp 1.000.000.000</span>
</div>

<h2>Statistik Penerima Beasiswa</h2>
<div class="stat-container">
    <div class="stat-box">
        <h3>Total Penerima</h3>
        <span style="font-size:2.5rem; font-weight:800; color:#4B00D1;">820</span>
    </div>
    <div class="stat-box">
        <h3>Mahasiswa Baru</h3>
        <span style="font-size:2.5rem; font-weight:800; color:#4B00D1;">240</span>
    </div>
    <div class="stat-box">
        <h3>On-Going</h3>
        <span style="font-size:2.5rem; font-weight:800; color:#4B00D1;">450</span>
    </div>
    <div class="stat-box">
        <h3>Skripsi</h3>
        <span style="font-size:2.5rem; font-weight:800; color:#4B00D1;">130</span>
    </div>
</div>

<h2>Statistik Distribusi Universitas</h2>
<div class="univ-split-container">
    
    <div class="univ-chart-col">
        <div class="chart-item">
            <div class="chart-label">
                <span>UNTIRTA</span>
            </div>
            <div class="chart-track">
                <div class="chart-fill color-untirta" style="width: 40%;"></div>
            </div>
        </div>

        <div class="chart-item">
            <div class="chart-label">
                <span>IPB</span>
            </div>
            <div class="chart-track">
                <div class="chart-fill color-ipb" style="width: 30%;"></div>
            </div>
        </div>

        <div class="chart-item">
            <div class="chart-label">
                <span>SGU</span>
            </div>
            <div class="chart-track">
                <div class="chart-fill color-sgu" style="width: 20%;"></div>
            </div>
        </div>

        <div class="chart-item">
            <div class="chart-label">
                <span>Universitas Lainnya</span>
            </div>
            <div class="chart-track">
                <div class="chart-fill color-lain" style="width: 10%;"></div>
            </div>
        </div>
    </div>

    <div class="univ-legend-col">
        <div class="legend-card lc-untirta">
            <span class="legend-name">UNTIRTA</span>
            <span class="legend-value text-untirta">40%</span>
        </div>
        <div class="legend-card lc-ipb">
            <span class="legend-name">IPB</span>
            <span class="legend-value text-ipb">30%</span>
        </div>
        <div class="legend-card lc-sgu">
            <span class="legend-name">SGU</span>
            <span class="legend-value text-sgu">20%</span>
        </div>
        <div class="legend-card lc-lain">
            <span class="legend-name">Lainnya</span>
            <span class="legend-value text-lain">10%</span>
        </div>
    </div>
</div>

<h2 id="panduan">Panduan Pendaftaran Beasiswa</h2>
<div class="panduan-container">
    
    <div class="panduan-box">
        <div class="step-number">1</div>
        <div class="panduan-text">
            Siapkan dokumen wajib: <strong>KTP, KK, KTM, Transkrip</strong>, & Surat Aktif Kuliah.
        </div>
    </div>

    <div class="panduan-box">
        <div class="step-number">2</div>
        <div class="panduan-text">
            Buat akun mahasiswa baru melalui menu <strong>"Daftar"</strong> pada navbar di atas.
        </div>
    </div>

    <div class="panduan-box">
        <div class="step-number">3</div>
        <div class="panduan-text">
            Isi formulir biodata dan upload seluruh berkas (PDF/JPG) dengan jelas.
        </div>
    </div>

    <div class="panduan-box">
        <div class="step-number">4</div>
        <div class="panduan-text">
            Kirim pendaftaran & pantau status seleksi berkala di dashboard akun Anda.
        </div>
    </div>

</div>
</div>

<?php include 'views/partials/footer.php'; ?>