<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* --- STYLE DASAR --- */
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        background: #F3E5F5; 
    }

    .layout { display: flex; width: 100%; min-height: 100vh; }

    /* --- SIDEBAR CONTAINER --- */
    .sidebar {
        width: 260px;
        height: 100vh;
        /* Gradient Ungu Premium */
        background: linear-gradient(180deg, #4B00D1 0%, #1a0033 100%);
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        padding: 25px 15px;
        box-sizing: border-box;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        z-index: 1000;
        box-shadow: 5px 0 25px rgba(0,0,0,0.15);
        overflow: visible;
    }

    .sidebar.minimized {
        width: 80px;
        padding: 25px 10px;
    }

    /* --- HEADER TITLE --- */
    .sidebar h2 {
        font-size: 1.2rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: center;
        margin-bottom: 40px;
        color: #E1BEE7;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 20px;
        white-space: nowrap;
        overflow: hidden;
        transition: opacity 0.3s;
    }

    .sidebar.minimized h2 {
        opacity: 0;
        pointer-events: none;
        position: absolute; 
    }

    /* --- MENU ITEMS --- */
    .menu-item {
        display: flex;
        align-items: center;
        gap: 15px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        margin-bottom: 10px;
        font-size: 14px; /* Font sedikit dikecilkan agar elegan */
        font-weight: 500;
        padding: 12px 18px;
        border-radius: 12px;
        transition: all 0.3s ease;
        white-space: nowrap;
        overflow: hidden;
    }

    /* Styling Icon Modern */
    .menu-item i {
        font-size: 18px; /* Ukuran icon */
        min-width: 25px; /* Lebar tetap agar teks rata */
        text-align: center;
        transition: all 0.3s;
    }

    /* Hover State */
    .menu-item:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .menu-item:hover i {
        color: #E1BEE7; /* Icon berubah warna saat hover */
        transform: scale(1.1);
    }

    /* --- LOGOUT BUTTON --- */
    a[href*="logout.php"] {
        margin-top: 40px;
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #ff8a80 !important;
    }

    a[href*="logout.php"]:hover {
        background: #ef4444;
        color: white !important;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    /* --- MINIMIZE LOGIC --- */
    .menu-text {
        transition: opacity 0.3s, width 0.3s;
        opacity: 1;
    }

    .sidebar.minimized .menu-text {
        opacity: 0;
        width: 0;
    }

    /* Center Icon saat minimize */
    .sidebar.minimized .menu-item {
        justify-content: center;
        padding: 12px 0;
    }
    
    .sidebar.minimized .menu-item i {
        font-size: 20px; /* Icon membesar sedikit saat minimize */
        margin: 0;
    }

    /* --- TOGGLE BUTTON (BULAT MODERN) --- */
    .toggle-btn {
        position: absolute;
        right: -18px;
        top: 32px;
        width: 36px;
        height: 36px;
        background: #9A00FF;
        color: white;
        border-radius: 50%;
        cursor: pointer;
        border: 4px solid #F3E5F5; /* Border warna background body */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 1001;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    .toggle-btn:hover {
        background: #FFFFFF;
        color: #4B00D1;
        transform: scale(1.1) rotate(180deg); /* Efek putar saat hover */
    }

    /* --- CONTENT AREA --- */
    .content {
        flex: 1;
        margin-left: 260px;
        padding: 40px;
        transition: margin-left 0.4s;
    }
    .content.expanded { margin-left: 80px; }

</style>

<div class="sidebar" id="sidebar">

    <div class="toggle-btn" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars-staggered"></i>
    </div>

    <h2>Mahasiswa</h2>

    <a href="dashboard_mahasiswa.php" class="menu-item">
        <i class="fa-solid fa-gauge-high"></i> 
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="biodata.php" class="menu-item">
        <i class="fa-solid fa-user-graduate"></i>
        <span class="menu-text">Biodata Diri</span>
    </a>

    <a href="pendaftaran.php" class="menu-item">
        <i class="fa-solid fa-file-pen"></i>
        <span class="menu-text">Pendaftaran</span>
    </a>

    <a href="lpj.php" class="menu-item">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        <span class="menu-text">Laporan LPJ</span>
    </a>

    <a href="kegiatan.php" class="menu-item">
        <i class="fa-solid fa-calendar-check"></i>
        <span class="menu-text">Laporan Kegiatan</span>
    </a>

    <a href="panduan.php" class="menu-item">
        <i class="fa-solid fa-book-open"></i>
        <span class="menu-text">Panduan</span>
    </a>

    <a href="cs_contact.php" class="menu-item">
        <i class="fa-solid fa-headset"></i>
        <span class="menu-text">CS Contact</span>
    </a>

    <a href="../../auth/logout.php" class="menu-item">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span class="menu-text">Logout</span>
    </a>

</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('minimized');
    document.getElementById('content')?.classList.toggle('expanded');
}
</script>