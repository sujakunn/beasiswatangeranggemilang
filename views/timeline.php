<?php include 'partials/navbar.php'; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- BACKGROUND DINAMIS (Konsisten) --- */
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

    /* --- HEADER SECTION --- */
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

    /* Sembunyikan HR bawaan agar tidak mengganggu garis timeline */
    hr { display: none; }


    /* --- TIMELINE CSS LOGIC --- */
    
    /* 1. SETUP JUDUL TAHAPAN (H2) SEBAGAI TITIK POIN */
    h2 {
        position: relative;
        max-width: 700px;
        margin: 0 auto 0 auto; /* Tengah, tanpa margin bawah */
        padding: 0 0 15px 60px; /* Padding kiri untuk tempat lingkaran */
        
        color: #4B00D1;
        font-size: 1.3rem;
        font-weight: 700;
        z-index: 2; /* Di atas garis */
    }

    /* Lingkaran Nomor/Titik (The Node) */
    h2::before {
        content: ''; 
        position: absolute;
        left: 0;
        top: 0;
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        border-radius: 50%;
        box-shadow: 0 0 0 4px #E1BEE7; /* Ring luar */
        z-index: 2;
    }

    /* Ikon di dalam lingkaran (Opsional, pakai CSS Checkmark/Dot) */
    h2::after {
        content: '\f00c'; /* FontAwesome Check */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        left: 11px;
        top: 8px;
        color: white;
        font-size: 16px;
    }


    /* 2. SETUP ISI TAHAPAN (P) SEBAGAI KARTU KONTEN */
    h2 + p {
        position: relative;
        max-width: 640px; /* Sedikit lebih kecil dari H2 */
        margin: 0 auto 40px auto; /* Tengah + Jarak ke step berikutnya */
        margin-left: auto; 
        margin-right: auto;
        /* Geser kartu supaya sejajar di kanan garis timeline */
        transform: translateX(30px); 
        
        background: #FFFFFF;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.08);
        border-left: 5px solid #9A00FF; /* Aksen warna di kiri kartu */
        line-height: 1.6;
        color: #555;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* GARIS VERTIKAL PENGHUBUNG (The Line) */
    /* Kita pakai pseudo-element pada P untuk menggambar garis di kirinya */
    h2 + p::before {
        content: '';
        position: absolute;
        left: -31px; /* Posisi lurus dengan lingkaran H2 */
        top: -40px; /* Mulai dari H2 */
        bottom: -60px; /* Sampai ke H2 berikutnya */
        width: 4px;
        background: #D1C4E9; /* Warna ungu muda */
        z-index: 0;
    }

    /* Khusus P terakhir, hilangkan garis ke bawah agar rapi */
    /* Kita gunakan nth-of-type selector jika memungkinkan, 
       tapi karena strukturnya flat, kita akali dengan ::after masking atau biarkan putus */
    
    /* Hover Effect pada Kartu */
    h2 + p:hover {
        transform: translateX(35px); /* Geser sedikit ke kanan */
        box-shadow: 0 15px 40px rgba(75, 0, 209, 0.15);
        background: #FAFAFA;
    }


    /* --- STYLING TANGGAL (STRONG) --- */
    h2 + p strong {
        display: inline-block;
        background: #F3E5F5; /* Background ungu sangat muda */
        color: #4B00D1;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 0.95rem;
        margin-bottom: 10px;
        border: 1px solid #E1BEE7;
    }
    
    /* Mengubah teks tanggal menjadi block agar baris baru rapi */
    h2 + p strong::before {
        content: '\f073'; /* Ikon Kalender */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        margin-right: 8px;
    }

</style>

<h1>Timeline Pendaftaran Beasiswa</h1>
<p>Berikut adalah tahapan proses seleksi Beasiswa Tangerang Gemilang:</p>

<hr>

<h2>1. Pendaftaran</h2>
<p>
Tanggal: <strong>1 Februari 2025 – 28 Februari 2025</strong><br>
Peserta melakukan pembuatan akun, mengisi formulir biodata diri, data akademik, serta mengunggah seluruh berkas persyaratan yang dibutuhkan dalam format PDF.
</p>

<h2>2. Seleksi Administrasi</h2>
<p>
Tanggal: <strong>1 Maret 2025 – 10 Maret 2025</strong><br>
Tim panitia akan melakukan verifikasi dan validasi terhadap kelengkapan serta kesesuaian berkas yang telah dikirimkan oleh calon penerima beasiswa.
</p>

<h2>3. Wawancara</h2>
<p>
Tanggal: <strong>15 Maret 2025 – 25 Maret 2025</strong><br>
Peserta yang dinyatakan lolos seleksi administrasi akan mendapatkan undangan melalui email/dashboard untuk mengikuti sesi wawancara (Online/Onsite).
</p>

<h2>4. Pengumuman</h2>
<p>
Tanggal: <strong>1 April 2025</strong><br>
Hasil akhir seleksi penerima Beasiswa Tangerang Gemilang akan diumumkan secara resmi melalui website SIBETANG dan Dashboard Mahasiswa.
</p>

<hr>

<?php include __DIR__ . '/partials/footer.php'; ?>