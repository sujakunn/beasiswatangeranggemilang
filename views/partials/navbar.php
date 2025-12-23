<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- NAV CONTAINER --- */
    nav {
        background: #FFFFFF !important; /* Timpa abu-abu jadi putih */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); /* Shadow halus */
        padding: 15px 40px !important; /* Spacing lebih lega */
        position: sticky;
        top: 0;
        z-index: 1000;
        font-family: 'Poppins', sans-serif;
        /* HTML sudah ada display:flex, kita manfaatkan itu */
    }

    /* --- LOGO IMAGE --- */
    /* Menargetkan gambar di dalam link navbar */
    nav > a img {
        height: 45px !important; /* Sedikit diperbesar */
        transition: transform 0.3s ease;
    }

    nav > a:hover img {
        transform: scale(1.05); /* Efek zoom sedikit saat logo dihover */
    }

    /* --- LIST MENU CONTAINER (UL) --- */
    nav ul {
        /* PENTING: flex: 1 membuat UL mengambil sisa ruang yang ada 
           sehingga kita bisa melempar login ke kanan */
        flex: 1; 
        align-items: center;
        gap: 30px !important; /* Jarak antar menu diperlebar */
    }

    /* --- STANDARD LINKS (Beranda, Timeline, dll) --- */
    nav ul li a {
        text-decoration: none;
        color: #555;
        font-weight: 500;
        font-size: 15px;
        position: relative;
        transition: color 0.3s;
        padding: 5px 0;
    }

    nav ul li a:hover {
        color: #4B00D1; /* Primary Purple */
    }

    /* Garis animasi di bawah link biasa */
    nav ul li a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 0;
        background-color: #9A00FF;
        transition: width 0.3s ease;
    }
    
    /* Jangan tampilkan garis pada tombol Login/Register */
    nav ul li a[href*="login.php"]::after,
    nav ul li a[href*="Register.php"]::after {
        display: none;
    }

    nav ul li a:hover::after {
        width: 100%;
    }


    /* --- LOGIKA POJOK KANAN (THE MAGIC TRICK) --- */
    /* Target Link LOGIN (item ke-2 dari belakang) */
    nav ul li:nth-last-child(2) {
        margin-left: auto; /* Mendorong dirinya & elemen setelahnya ke ujung kanan */
    }


    /* --- TOMBOL LOGIN & REGISTER STYLE --- */
    
    /* Reset style dasar untuk tombol */
    nav ul li a[href*="login.php"],
    nav ul li a[href*="Register.php"] {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* 1. LOGIN (Outline Style) */
    nav ul li a[href*="login.php"] {
        background: transparent;
        color: #4B00D1;
        border: 2px solid #4B00D1;
    }
    
    /* Icon Login */
    nav ul li a[href*="login.php"]::before {
        content: "\f090"; /* Icon Sign In */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
    }

    nav ul li a[href*="login.php"]:hover {
        background: #F0E6FF; /* Soft Lavender */
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.15);
    }

    /* 2. REGISTER (Solid Gradient Style) */
    nav ul li a[href*="Register.php"] {
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: #FFFFFF !important;
        border: 2px solid transparent; /* Supaya ukuran sama dengan login */
        box-shadow: 0 4px 15px rgba(154, 0, 255, 0.3);
    }

    /* Icon Register */
    nav ul li a[href*="Register.php"]::before {
        content: "\f234"; /* Icon User Plus */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
    }

    nav ul li a[href*="Register.php"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(154, 0, 255, 0.5);
        filter: brightness(1.1);
    }

</style>

<nav style="background:#eee; padding:10px; display:flex; align-items:center;">

  <a href="/sibetang1/index.php" style="margin-right:20px;">
    <img src="/sibetang1/assets/img/btg.png" 
         alt="Logo BTG" 
         style="height:40px;">
  </a>

  <ul style="display:flex; gap:20px; list-style:none; margin:0; padding:0;">
    <li><a href="/sibetang1/index.php">Beranda</a></li>
    <li><a href="/sibetang1/views/timeline.php">Timeline Pendaftaran</a></li>
    <li><a href="/sibetang1/views/berita.php">Berita</a></li>
    <li><a href="/sibetang1/views/daftar_seleksi.php">Daftar Seleksi</a></li>
    <li><a href="/sibetang1/views/perguruan_tinggi.php">Perguruan Tinggi</a></li>
    <li><a href="/sibetang1/auth/login.php">Login</a></li>
    <li><a href="/sibetang1/auth/Register.php">Register</a></li>
  </ul>

</nav>