<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* --- GLOBAL SETTINGS --- */
    body {
        font-family: 'Poppins', sans-serif;
        background: #F3E5F5;
        margin: 0;
    }

    /* --- SIDEBAR CONTAINER (SCROLL KIRI) --- */
    .sidebar-admin {
        width: 260px;
        height: 100vh;
        background: linear-gradient(180deg, #4B00D1 0%, #1a0033 100%);
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        /* Padding: Kiri lebih kecil karena ada scrollbar, Kanan lebih besar */
        padding: 25px 15px 25px 5px; 
        box-sizing: border-box;
        transition: width 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        z-index: 1000;
        box-shadow: 5px 0 25px rgba(0,0,0,0.15);
        border-right: 1px solid rgba(255,255,255,0.1);
        
        /* MAGIC TRICK: Scrollbar Pindah Kiri */
        overflow-y: auto; 
        direction: rtl; /* Memaksa elemen antarmuka (scrollbar) ke kiri */
    }

    /* RESET ARAH TEXT ANAK ELEMEN */
    /* Karena parent di-set RTL, anak-anaknya harus dibalikkan ke LTR */
    .sidebar-admin > * {
        direction: ltr; 
        text-align: left;
    }

    /* Kustomisasi Scrollbar (Agar tipis & ungu transparan) */
    .sidebar-admin::-webkit-scrollbar {
        width: 6px;
    }
    .sidebar-admin::-webkit-scrollbar-track {
        background: transparent;
    }
    .sidebar-admin::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }
    .sidebar-admin::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.4);
    }

    /* State Minimized */
    .sidebar-admin.minimized {
        width: 80px;
        padding: 25px 5px; /* Sesuaikan padding */
        overflow-y: visible; /* Matikan scroll saat kecil agar rapi */
        direction: ltr; /* Kembalikan arah normal saat kecil */
    }

    /* --- HEADER (JUDUL) --- */
    .sidebar-admin h3 {
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: center;
        margin-top: 15px;
        margin-bottom: 30px;
        color: #FFFFFF;
        text-shadow: 0 2px 5px rgba(0,0,0,0.4);
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding-bottom: 20px;
        white-space: nowrap;
        overflow: hidden;
        transition: opacity 0.3s ease;
        margin-left: 10px; /* Kompensasi padding scrollbar */
        margin-right: 10px;
    }

    .sidebar-admin.minimized h3 {
        opacity: 0;
        pointer-events: none;
        position: absolute;
    }

    /* --- MENU ITEMS --- */
    .menu-admin {
        display: flex;
        align-items: center;
        gap: 15px;
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 500;
        padding: 12px 15px;
        border-radius: 12px;
        transition: all 0.3s ease;
        white-space: nowrap;
        overflow: hidden;
        margin-left: 10px; /* Geser sedikit dari scrollbar kiri */
    }

    .menu-admin i {
        font-size: 18px;
        min-width: 25px;
        text-align: center;
        color: #E1BEE7;
        transition: transform 0.3s;
    }

    /* Hover State */
    .menu-admin:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .menu-admin:hover i {
        color: #FFFFFF;
        transform: scale(1.1);
    }

    /* --- LOGOUT BUTTON --- */
    a[href*="logout.php"] {
        margin-top: 30px !important;
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #ff8a80 !important;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 15px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        white-space: nowrap;
        overflow: hidden;
        margin-left: 10px;
        margin-bottom: 20px; /* Jarak bawah agar scrollbar enak */
    }

    a[href*="logout.php"]:hover {
        background: #ef4444;
        color: white !important;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    /* --- MINIMIZE LOGIC --- */
    .menu-text {
        transition: opacity 0.3s ease;
        opacity: 1;
    }

    .sidebar-admin.minimized .menu-text {
        opacity: 0;
        width: 0;
        display: none;
    }

    /* Center Icon saat minimize */
    .sidebar-admin.minimized .menu-admin,
    .sidebar-admin.minimized a[href*="logout.php"] {
        justify-content: center;
        margin-left: 0; /* Reset margin */
        padding: 12px 0;
    }

    .sidebar-admin.minimized i {
        font-size: 20px;
        margin: 0;
    }

    /* --- TOMBOL TOGGLE (FIXED POSITION) --- */
    /* Karena scrollbar di kiri, tombol toggle di kanan aman pakai fixed */
    .toggle-btn-admin {
        position: fixed; 
        top: 90px;
        width: 32px;
        height: 32px;
        background: #9A00FF;
        color: white;
        border-radius: 50%;
        cursor: pointer;
        border: 3px solid #F3E5F5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        z-index: 1002;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        
        /* Kalkulasi Posisi */
        left: 244px; /* Sidebar (260) - 16px */
        transition: left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .toggle-btn-admin:hover {
        background: #FFFFFF;
        color: #4B00D1;
        transform: scale(1.1);
    }

    /* Posisi Tombol saat Sidebar Minimize */
    .sidebar-admin.minimized .toggle-btn-admin {
        left: 64px; /* Sidebar (80) - 16px */
    }

</style>

<div class="sidebar-admin" id="sidebarAdmin">

    <div class="toggle-btn-admin" onclick="toggleSidebarAdmin()">
        <i class="fa-solid fa-bars"></i>
    </div>

    <h3>ADMIN / KESRA</h3>

    <a href="../admin/dashboard_admin.php" class="menu-admin">
        <i class="fa-solid fa-gauge-high"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="../admin/pendaftaran.php" class="menu-admin">
        <i class="fa-solid fa-file-import"></i>
        <span class="menu-text">Pendaftaran</span>
    </a>

    <a href="../admin/verifikasi_seleksi.php" class="menu-admin">
        <i class="fa-solid fa-clipboard-check"></i>
        <span class="menu-text">Verif. Seleksi</span>
    </a>

    <a href="../admin/penerima_beasiswa.php" class="menu-admin">
        <i class="fa-solid fa-user-graduate"></i>
        <span class="menu-text">Penerima</span>
    </a>

    <a href="../admin/verifikasi_lpj.php" class="menu-admin">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span class="menu-text">Verif. LPJ</span>
    </a>

    <a href="../admin/verifikasi_kegiatan.php" class="menu-admin">
        <i class="fa-solid fa-list-check"></i>
        <span class="menu-text">Verif. Kegiatan</span>
    </a>

    <a href="../admin/data_pt.php" class="menu-admin">
        <i class="fa-solid fa-building-columns"></i>
        <span class="menu-text">Data PT</span>
    </a>

    <a href="../admin/berita.php" class="menu-admin">
        <i class="fa-solid fa-newspaper"></i>
        <span class="menu-text">Berita</span>
    </a>

    <a href="../admin/log_aktivitas.php" class="menu-admin">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span class="menu-text">Log Aktivitas</span>
    </a>

    <a href="../admin/panduan.php" class="menu-admin">
        <i class="fa-solid fa-book"></i>
        <span class="menu-text">Panduan</span>
    </a>

    <a href="../admin/cs_it.php" class="menu-admin">
        <i class="fa-solid fa-headset"></i>
        <span class="menu-text">CS IT</span>
    </a>

    <a href="/sibetang1/auth/logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span class="menu-text">Logout</span>
    </a>

</div>

<script>
function toggleSidebarAdmin() {
    const sidebar = document.getElementById('sidebarAdmin');
    // Ganti 'contentAdmin' dengan ID div konten di halaman dashboard admin Anda
    const content = document.getElementById('contentAdmin'); 

    sidebar.classList.toggle('minimized');

    if (content) {
        content.classList.toggle('expanded');
    }
}
</script>