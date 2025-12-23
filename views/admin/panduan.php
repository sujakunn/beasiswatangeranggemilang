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

    /* Maximize saat sidebar kecil */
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

    /* --- ACCORDION STYLE --- */
    details {
        background: #FFFFFF;
        border-radius: 15px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.05);
        border: 1px solid rgba(0,0,0,0.02);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    details:hover {
        box-shadow: 0 10px 25px rgba(75, 0, 209, 0.1);
        transform: translateY(-2px);
    }

    details[open] {
        border-left: 5px solid #9A00FF; /* Marker Ungu saat aktif */
    }

    /* Header Accordion */
    summary {
        padding: 20px 25px;
        font-weight: 600;
        color: #4B00D1;
        cursor: pointer;
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 1.1rem;
    }

    /* Icon Panah Custom */
    summary::after {
        content: '\f078'; /* Chevron Down */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        transition: transform 0.3s;
        color: #ccc;
    }

    details[open] summary::after {
        transform: rotate(180deg);
        color: #9A00FF;
    }

    summary::-webkit-details-marker { display: none; }

    /* Isi Konten */
    .guide-content {
        padding: 0 25px 25px 25px;
        color: #555;
        line-height: 1.8;
        border-top: 1px solid #F3E5F5;
        animation: fadeIn 0.5s ease;
    }

    .guide-content p { margin-bottom: 10px; font-size: 0.95rem; }
    
    .guide-content ul {
        padding-left: 20px;
        margin-top: 10px;
    }

    .guide-content li {
        margin-bottom: 8px;
    }

    /* Icon Bulat di Header */
    .icon-guide {
        margin-right: 15px;
        width: 35px;
        height: 35px;
        background: #F3E5F5;
        color: #4B00D1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 16px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
    }

</style>

<div id="contentAdmin">
    <h1>Panduan Administrator</h1>
    <p>Panduan teknis pengelolaan sistem beasiswa untuk Admin Kesra.</p>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-clipboard-check"></i></span>
                Verifikasi Pendaftaran Mahasiswa
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Langkah-langkah melakukan verifikasi berkas pendaftar baru:</p>
            <ul>
                <li>Masuk ke menu <strong>"Pendaftaran"</strong> atau <strong>"Verifikasi Seleksi"</strong>.</li>
                <li>Klik tombol <strong>"Review"</strong> pada data mahasiswa dengan status <em>Menunggu Verifikasi</em>.</li>
                <li>Periksa kelengkapan berkas (KTP, KK, Surat Keterangan, dll).</li>
                <li>Jika valid, berikan skor penilaian dan ubah status menjadi <strong>"Lolos Seleksi"</strong>.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-building-columns"></i></span>
                Manajemen Perguruan Tinggi
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Cara mengelola data mitra kampus:</p>
            <ul>
                <li>Buka menu <strong>"Data Perguruan Tinggi"</strong>.</li>
                <li>Gunakan tombol <strong>"Tambah PT Baru"</strong> untuk mendaftarkan mitra baru.</li>
                <li>Tentukan kuota maksimal penerima beasiswa untuk setiap kampus.</li>
                <li>Anda dapat menonaktifkan status kerjasama jika kontrak telah habis.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-money-check-dollar"></i></span>
                Update Status Pencairan Dana
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Memperbarui status transfer dana beasiswa:</p>
            <ul>
                <li>Masuk ke menu <strong>"Penerima Beasiswa"</strong>.</li>
                <li>Filter data berdasarkan status <em>"Proses Transfer"</em>.</li>
                <li>Jika dana dari Bank Banten/Mitra sudah cair, klik tombol aksi dan pilih <strong>"Tandai Cair"</strong>.</li>
                <li>Mahasiswa akan menerima notifikasi status pencairan di dashboard mereka.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-newspaper"></i></span>
                Publikasi Berita & Pengumuman
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Mengelola informasi pada halaman depan website:</p>
            <ul>
                <li>Buka menu <strong>"Berita Website"</strong>.</li>
                <li>Klik <strong>"Buat Berita Baru"</strong>.</li>
                <li>Isi Judul, Kategori, dan Konten Berita. Upload gambar thumbnail jika ada.</li>
                <li>Pilih status <strong>"Published"</strong> untuk menayangkan langsung, atau <strong>"Draft"</strong> untuk menyimpan sementara.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-shield-halved"></i></span>
                Audit Log Aktivitas
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Memantau keamanan dan riwayat penggunaan sistem:</p>
            <ul>
                <li>Buka menu <strong>"Log Aktivitas"</strong>.</li>
                <li>Gunakan filter tanggal atau role untuk mencari aktivitas mencurigakan.</li>
                <li>Log mencatat aksi Login, Insert Data, Update, dan Delete beserta alamat IP pengguna.</li>
            </ul>
        </div>
    </details>

</div>