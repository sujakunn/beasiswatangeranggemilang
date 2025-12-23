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
        margin-bottom: 10px;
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

    p { color: #666; font-size: 1.1rem; margin-bottom: 40px; }

    /* --- CONTACT CARDS (TRANSFORMASI UL/LI) --- */
    
    /* Target Container List */
    div[style*="margin-top:20px"] ul {
        list-style: none; /* Hilangkan bullet point */
        padding: 0;
        margin: 0;
        display: flex; /* Ubah jadi Flexbox */
        gap: 30px;
        flex-wrap: wrap; /* Agar responsif turun ke bawah */
    }

    /* Target Item List (Menjadi Kartu) */
    div[style*="margin-top:20px"] li {
        background: #FFFFFF;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        flex: 1; /* Lebar sama rata */
        min-width: 250px; /* Lebar minimal */
        text-align: center;
        font-size: 1.1rem;
        color: #555;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.02);
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 15px; /* Jarak ikon ke teks */
    }

    /* Efek Hover Kartu */
    div[style*="margin-top:20px"] li:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(75, 0, 209, 0.15);
    }

    /* --- MENAMBAHKAN IKON OTOMATIS (CSS MAGIC) --- */
    
    /* Styling Dasar Ikon (Pseudo-element) */
    div[style*="margin-top:20px"] li::before {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 3rem;
        margin-bottom: 10px;
        background: -webkit-linear-gradient(45deg, #4B00D1, #9A00FF);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: block;
    }

    /* 1. Item Pertama (Email) */
    div[style*="margin-top:20px"] li:nth-child(1) {
        border-bottom: 5px solid #EA4335; /* Warna Gmail */
    }
    div[style*="margin-top:20px"] li:nth-child(1)::before {
        content: "\f0e0"; /* Icon Envelope */
        background: -webkit-linear-gradient(45deg, #EA4335, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* 2. Item Kedua (WhatsApp) */
    div[style*="margin-top:20px"] li:nth-child(2) {
        border-bottom: 5px solid #25D366; /* Warna WA */
    }
    div[style*="margin-top:20px"] li:nth-child(2)::before {
        content: "\f232"; /* Icon WhatsApp (Brands) */
        font-family: "Font Awesome 6 Brands"; /* Khusus Brand */
        background: -webkit-linear-gradient(45deg, #25D366, #128C7E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* 3. Item Ketiga (Jam Layanan) */
    div[style*="margin-top:20px"] li:nth-child(3) {
        border-bottom: 5px solid #4B00D1; /* Warna Tema */
    }
    div[style*="margin-top:20px"] li:nth-child(3)::before {
        content: "\f017"; /* Icon Clock */
    }

    /* Responsive */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; padding: 20px; }
        .content.expanded { margin-left: 0; }
        div[style*="margin-top:20px"] ul { flex-direction: column; }
    }

</style>

<div class="content" id="content">
    <h1>CS Contact</h1>

    <p>Tim support siap membantu Anda jika mengalami kendala teknis.</p>

    <div style="margin-top:20px;">
        <ul>
            <li>Email: support@sibetang.com</li>
            <li>WhatsApp: 0812-3456-7890</li>
            <li>Jam Layanan: 08.00 - 16.00 WIB</li>
        </ul>
    </div>
</div>