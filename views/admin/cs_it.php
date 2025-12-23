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

    /* --- CONTENT AREA (LOGIKA MAXIMIZE) --- */
    #contentAdmin {
        margin-left: 260px; /* Lebar default sidebar */
        padding: 40px !important;
        min-height: 100vh;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
        box-sizing: border-box;
        
        /* Transisi agar animasi halus */
        transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Class ini akan dipanggil oleh Script di bawah saat tombol ditekan */
    #contentAdmin.expanded {
        margin-left: 80px !important; /* Lebar saat sidebar kecil */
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

    p { color: #666 !important; font-size: 1.1rem !important; margin-bottom: 40px !important; }

    /* --- CONTACT CARDS --- */
    .contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .contact-list li {
        background: #FFFFFF;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        flex: 1;
        min-width: 250px;
        text-align: center;
        font-size: 1.1rem;
        color: #555;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 15px;
        cursor: pointer;
    }

    .contact-list li:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(75, 0, 209, 0.15);
    }

    /* --- ICONS --- */
    .contact-list li::before {
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 3rem;
        margin-bottom: 10px;
        background: -webkit-linear-gradient(45deg, #4B00D1, #9A00FF);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: block;
    }

    /* Kartu 1: Email */
    .contact-list li:nth-child(1) { border-bottom: 5px solid #EA4335; }
    .contact-list li:nth-child(1)::before {
        content: "\f0e0";
        background: -webkit-linear-gradient(45deg, #EA4335, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Kartu 2: WhatsApp */
    .contact-list li:nth-child(2) { border-bottom: 5px solid #25D366; }
    .contact-list li:nth-child(2)::before {
        content: "\f232";
        font-family: "Font Awesome 6 Brands";
        background: -webkit-linear-gradient(45deg, #25D366, #128C7E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Kartu 3: Server Status */
    .contact-list li:nth-child(3) { border-bottom: 5px solid #3b82f6; }
    .contact-list li:nth-child(3)::before {
        content: "\f233";
        background: -webkit-linear-gradient(45deg, #3b82f6, #60a5fa);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Responsive Mobile */
    @media (max-width: 768px) {
        #contentAdmin { margin-left: 0 !important; width: 100%; padding: 20px !important; }
        .contact-list { flex-direction: column; }
    }

</style>

<div id="contentAdmin">
    <h1>CS IT Support</h1>
    <p>Hubungi tim teknis IT jika terjadi kendala sistem, error, atau masalah akses data.</p>

    <div style="margin-top:20px;">
        <ul class="contact-list">
            <li>
                <strong>Email Support</strong>
                it.support@sibetang.id
            </li>
            <li>
                <strong>WhatsApp Teknis</strong>
                0812-9999-ITIT
            </li>
            <li>
                <strong>Server Status</strong>
                Normal (Uptime 99.9%)
            </li>
        </ul>
    </div>
</div>

<script>
    // Kita override fungsi toggleSidebarAdmin untuk memastikan ID yang benar terpanggil
    // Jaga-jaga jika script di sidebar.php tidak menemukan contentAdmin
    
    // Cek apakah fungsi sudah ada, jika belum/mau ditimpa agar aman:
    window.toggleSidebarAdmin = function() {
        const sidebar = document.getElementById('sidebarAdmin');
        const content = document.getElementById('contentAdmin');

        // Toggle class 'minimized' pada sidebar (jika ada)
        if (sidebar) {
            sidebar.classList.toggle('minimized');
        }

        // Toggle class 'expanded' pada konten (jika ada)
        if (content) {
            content.classList.toggle('expanded');
        }
    };
</script>