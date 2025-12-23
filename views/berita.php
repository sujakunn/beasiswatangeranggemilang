<?php include 'partials/navbar.php'; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- BACKGROUND DINAMIS (Sama seperti halaman lain) --- */
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: #444;
        background: linear-gradient(-45deg, #E1BEE7, #FFFFFF, #F3E5F5, #D1C4E9);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        margin: 0;
        padding-bottom: 0;
    }

    /* --- HEADER TITLE --- */
    h1 {
        text-align: center;
        color: #4B00D1;
        font-weight: 800;
        font-size: 2.5rem;
        margin-top: 50px;
        margin-bottom: 10px;
        text-shadow: 0 2px 10px rgba(75, 0, 209, 0.1);
    }

    h1 + p {
        text-align: center;
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 50px;
    }

    /* Sembunyikan HR bawaan karena kita pakai margin Card */
    hr { display: none; }


    /* --- NEWS CARD CONSTRUCTION (THE TRICK) --- */
    /* Kita akan menyusun H2, P(isi), dan P(link) agar terlihat menyatu */

    /* 1. BAGIAN ATAS KARTU (JUDUL - H2) */
    h2 {
        background: #FFFFFF;
        max-width: 800px;
        margin: 0 auto; /* Tengah */
        padding: 30px 30px 15px 30px; /* Padding bawah kecil agar nyambung ke teks */
        
        border-radius: 20px 20px 0 0; /* Bulat atas saja */
        
        color: #4B00D1;
        font-size: 1.4rem;
        font-weight: 700;
        position: relative;
        z-index: 1;
        /* Shadow tipis di kiri kanan atas */
        box-shadow: 0 -5px 20px rgba(75, 0, 209, 0.05), 
                    5px 0 20px rgba(75, 0, 209, 0.05), 
                    -5px 0 20px rgba(75, 0, 209, 0.05);
        
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* Ikon Berita Otomatis di samping Judul */
    h2::before {
        content: '\f1ea'; /* Icon Newspaper FontAwesome */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        background: #F3E5F5;
        color: #9A00FF;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 18px;
    }

    /* 2. BAGIAN TENGAH KARTU (ISI BERITA - P SETELAH H2) */
    h2 + p {
        background: #FFFFFF;
        max-width: 800px;
        margin: 0 auto;
        padding: 5px 30px 15px 30px;
        
        color: #555;
        line-height: 1.8;
        font-size: 1rem;
        
        /* Shadow kiri kanan saja (supaya terlihat nyambung) */
        box-shadow: 5px 0 20px rgba(75, 0, 209, 0.05), 
                    -5px 0 20px rgba(75, 0, 209, 0.05);
    }

    /* 3. BAGIAN BAWAH KARTU (TOMBOL - P KEDUA SETELAH H2) */
    h2 + p + p {
        background: #FFFFFF;
        max-width: 800px;
        margin: 0 auto 40px auto; /* Margin bottom 40px memberi jarak antar berita */
        padding: 0 30px 30px 30px;
        
        border-radius: 0 0 20px 20px; /* Bulat bawah saja */
        
        /* Shadow lengkap bawah */
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.1),
                    5px 0 20px rgba(75, 0, 209, 0.05), 
                    -5px 0 20px rgba(75, 0, 209, 0.05);
    }

    /* --- STYLING TOMBOL 'BACA SELENGKAPNYA' --- */
    h2 + p + p a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: #ffffff;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(154, 0, 255, 0.3);
    }

    /* Efek Hover Tombol */
    h2 + p + p a:hover {
        transform: translateX(5px); /* Geser sedikit */
        box-shadow: 0 8px 25px rgba(154, 0, 255, 0.5);
        background: linear-gradient(135deg, #5800e1, #aa33ff);
    }

    /* Tambah panah otomatis di tombol */
    h2 + p + p a::after {
        content: '\f061'; /* Arrow Right Icon */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 12px;
    }

    /* --- RESPONSIVE MOBILE --- */
    @media (max-width: 600px) {
        h2, h2 + p, h2 + p + p {
            padding-left: 20px;
            padding-right: 20px;
            border-radius: 0; /* Jadi kotak penuh di HP agar rapi */
        }
        h2 { border-radius: 15px 15px 0 0; }
        h2 + p + p { border-radius: 0 0 15px 15px; }
    }

</style>

<h1>Berita Beasiswa</h1>
<p>Berikut adalah berita terbaru mengenai program Beasiswa Tangerang Gemilang:</p>

<hr>

<h2>1. Pembukaan Pendaftaran Beasiswa 2025</h2>
<p>
Pemerintah Kabupaten Tangerang resmi membuka pendaftaran Beasiswa Tangerang Gemilang tahun 2025.
Calon peserta dapat mendaftar melalui sistem SIBETANG mulai 1 Februari 2025.
</p>
<p><a href="berita_detail1.php">Baca Selengkapnya</a></p>

<hr>

<h2>2. Pengumuman Hasil Seleksi Administrasi 2024</h2>
<p>
Seleksi administrasi untuk beasiswa tahun 2024 telah selesai dilakukan.  
Daftar peserta yang lolos dapat dilihat melalui halaman resmi ini.
</p>
<p><a href="berita_detail2.php">Baca Selengkapnya</a></p>

<hr>

<h2>3. Sosialisasi Beasiswa ke Perguruan Tinggi</h2>
<p>
Dinas Pendidikan mengadakan sosialisasi program beasiswa ke beberapa perguruan tinggi di wilayah Banten dan Jakarta
guna meningkatkan partisipasi mahasiswa dalam program ini.
</p>
<p><a href="berita_detail3.php">Baca Selengkapnya</a></p>

<hr>

<?php include __DIR__ . '/partials/footer.php'; ?>