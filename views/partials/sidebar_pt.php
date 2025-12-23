<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    /* --- GLOBAL SETTINGS --- */
    body {
        font-family: 'Poppins', sans-serif;
        background: #F3E5F5;
        margin: 0;
    }

    /* --- SIDEBAR CONTAINER --- */
    .sidebar-pt {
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

    /* State Minimized */
    .sidebar-pt.minimized {
        width: 80px;
        padding: 25px 10px;
    }

    /* --- HEADER (JUDUL H3) --- */
    .sidebar-pt h3 {
        font-size: 1.1rem;      /* Ukuran pas untuk H3 Sidebar */
        font-weight: 700;       /* Bold agar tegas */
        text-transform: uppercase;
        letter-spacing: 1px;
        text-align: center;
        margin-top: 15px;       /* Jarak atas sedikit ditambah */
        margin-bottom: 30px;
        
        /* WARNA PUTIH BERSIH & SHADOW AGAR JELAS */
        color: #FFFFFF; 
        text-shadow: 0 2px 5px rgba(0,0,0,0.4); 
        
        border-bottom: 1px solid rgba(255,255,255,0.2); /* Garis pemisah halus */
        padding-bottom: 20px;
        
        white-space: nowrap;
        overflow: hidden;
        transition: opacity 0.3s ease, padding 0.3s;
    }

    /* Sembunyikan Judul saat Minimize */
    .sidebar-pt.minimized h3 {
        opacity: 0;
        padding: 0;
        height: 0;
        margin: 0;
        pointer-events: none;
    }

    /* --- MENU ITEMS --- */
    .menu-pt {
        display: flex;
        align-items: center;
        gap: 15px;
        color: rgba(255,255,255,0.9); /* Putih agak transparan */
        text-decoration: none;
        margin-bottom: 10px;
        font-size: 14px;
        font-weight: 500;
        padding: 12px 18px;
        border-radius: 12px;
        transition: all 0.3s ease;
        white-space: nowrap;
        overflow: hidden;
    }

    .menu-pt i {
        font-size: 18px;
        min-width: 25px;
        text-align: center;
        color: #E1BEE7; /* Icon warna ungu muda */
        transition: transform 0.3s;
    }

    /* Hover State */
    .menu-pt:hover {
        background: rgba(255, 255, 255, 0.2); /* Efek kaca lebih terang */
        color: #ffffff;
        transform: translateX(5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .menu-pt:hover i {
        color: #FFFFFF;
        transform: scale(1.1);
    }

    /* --- LOGOUT BUTTON --- */
    a[href*="logout.php"] {
        margin-top: 40px !important;
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #ff8a80 !important;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 18px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        white-space: nowrap;
        overflow: hidden;
    }

    a[href*="logout.php"]:hover {
        background: #ef4444;
        color: white !important;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    /* --- MINIMIZE LOGIC --- */
    .menu-text-pt {
        transition: opacity 0.3s ease;
        opacity: 1;
    }

    .sidebar-pt.minimized .menu-text-pt {
        opacity: 0;
        width: 0;
        display: none; /* Hilangkan teks sepenuhnya */
    }

    /* Center Icon saat minimize */
    .sidebar-pt.minimized .menu-pt,
    .sidebar-pt.minimized a[href*="logout.php"] {
        justify-content: center;
        padding: 12px 0;
    }

    .sidebar-pt.minimized i {
        font-size: 22px; /* Perbesar ikon sedikit saat mode kecil */
        margin: 0;
    }

    /* --- TOGGLE BUTTON --- */
    .toggle-btn-pt {
        position: absolute;
        right: -15px;
        top: 90px; /* Posisi disesuaikan agar tidak nabrak judul H3 */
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
        z-index: 1001;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    .toggle-btn-pt:hover {
        background: #FFFFFF;
        color: #4B00D1;
        transform: scale(1.1);
    }

    /* Separator HR */
    hr {
        border-color: rgba(255,255,255,0.15) !important;
        margin: 15px 0;
    }

</style>

<div class="sidebar-pt" id="sidebarPT">

    <h3>PERGURUAN TINGGI</h3>

    <div class="toggle-btn-pt" onclick="toggleSidebarPT()">
        <i class="fa-solid fa-bars"></i>
    </div>

    <a href="dashboard_pt.php" class="menu-pt">
        <i class="fa-solid fa-chart-pie"></i> 
        <span class="menu-text-pt">Dashboard</span>
    </a>

    <a href="data_mahasiswa.php" class="menu-pt">
        <i class="fa-solid fa-user-group"></i> 
        <span class="menu-text-pt">Data Mahasiswa</span>
    </a>

    <a href="data_pendaftar.php" class="menu-pt">
        <i class="fa-solid fa-file-pen"></i> 
        <span class="menu-text-pt">Data Pendaftar</span>
    </a>

    <a href="data_penerima.php" class="menu-pt">
        <i class="fa-solid fa-user-graduate"></i> 
        <span class="menu-text-pt">Data Penerima</span>
    </a>

    <a href="lpj_mahasiswa.php" class="menu-pt">
        <i class="fa-solid fa-folder-open"></i> 
        <span class="menu-text-pt">Data LPJ</span>
    </a>

    <hr>

    <a href="panduan.php" class="menu-pt">
        <i class="fa-solid fa-book"></i> 
        <span class="menu-text-pt">Panduan</span>
    </a>

    <a href="cs_contact.php" class="menu-pt">
        <i class="fa-solid fa-headset"></i> 
        <span class="menu-text-pt">CS Contact</span>
    </a>

    <a href="../../auth/logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span class="menu-text-pt">Logout</span>
    </a>
</div>

<script>
function toggleSidebarPT() {
    const sidebar = document.getElementById('sidebarPT');
    // Coba ambil konten dashboard jika ada di halaman tersebut
    const content = document.getElementById('contentPT'); 

    sidebar.classList.toggle('minimized');

    // Jika ada elemen konten, toggle juga class expanded-nya
    if (content) {
        content.classList.toggle('expanded');
    }
}
</script>