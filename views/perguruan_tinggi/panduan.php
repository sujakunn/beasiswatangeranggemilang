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

    /* --- CONTENT AREA --- */
    #contentPT {
        margin-left: 260px;
        padding: 40px;
        min-height: 100vh;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    #contentPT.expanded {
        margin-left: 80px; 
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

    p { color: #666; font-size: 1rem; margin-bottom: 30px; }

    /* --- ACCORDION STYLE (Panduan) --- */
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
        border-left: 5px solid #9A00FF; /* Marker aktif */
    }

    /* Header Accordion */
    summary {
        padding: 20px 25px;
        font-weight: 600;
        color: #4B00D1;
        cursor: pointer;
        list-style: none; /* Hilangkan panah default */
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 1.1rem;
    }

    /* Custom Icon Panah */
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

    /* Hide default marker for Webkit */
    summary::-webkit-details-marker { display: none; }

    /* Isi Konten Accordion */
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

    /* Icon di sebelah judul */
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
        #contentPT { margin-left: 0; width: 100%; padding: 20px; }
    }

</style>

<div id="contentPT">
    <h1>Panduan Penggunaan</h1>
    <p>Panduan lengkap pengelolaan data beasiswa untuk Admin Perguruan Tinggi.</p>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-user-check"></i></span>
                Verifikasi Data Pendaftar
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Admin PT wajib melakukan verifikasi terhadap mahasiswa yang mendaftar.</p>
            <ul>
                <li>Buka menu <strong>"Data Pendaftar"</strong> pada sidebar.</li>
                <li>Cari nama mahasiswa atau filter berdasarkan status <em>"Menunggu Verifikasi"</em>.</li>
                <li>Klik tombol aksi untuk melihat detail berkas.</li>
                <li>Jika berkas valid, klik <strong>"Verifikasi"</strong>. Jika tidak, berikan catatan penolakan.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                Validasi Laporan LPJ
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Setiap penerima beasiswa wajib mengunggah LPJ penggunaan dana.</p>
            <ul>
                <li>Masuk ke menu <strong>"Data LPJ"</strong>.</li>
                <li>Periksa file PDF bukti penggunaan dana yang diunggah mahasiswa.</li>
                <li>Pastikan nominal yang dilaporkan sesuai dengan dana yang disalurkan.</li>
                <li>Ubah status menjadi <strong>"Disetujui"</strong> jika sudah sesuai.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-money-bill-transfer"></i></span>
                Monitoring Penyaluran Dana
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Pantau status pencairan dana beasiswa ke rekening mahasiswa.</p>
            <ul>
                <li>Buka menu <strong>"Data Penerima"</strong>.</li>
                <li>Lihat kolom <em>Status Penyaluran</em>.</li>
                <li>Jika status masih <em>"Proses Transfer"</em> lebih dari 14 hari kerja, silakan hubungi tim Helpdesk SIBETANG.</li>
            </ul>
        </div>
    </details>

    <details>
        <summary>
            <div>
                <span class="icon-guide"><i class="fa-solid fa-user-pen"></i></span>
                Update Data Mahasiswa
            </div>
        </summary>
        <div class="guide-content">
            <p style="margin-top:15px;">Jika terdapat perubahan data akademik mahasiswa (IPK, Semester, Status Aktif).</p>
            <ul>
                <li>Pilih menu <strong>"Data Mahasiswa"</strong>.</li>
                <li>Cari mahasiswa yang bersangkutan.</li>
                <li>Lakukan pembaruan data IPK setiap akhir semester untuk evaluasi kelanjutan beasiswa.</li>
            </ul>
        </div>
    </details>

</div>