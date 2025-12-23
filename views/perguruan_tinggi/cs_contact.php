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

    /* Class Expand untuk Maximize saat sidebar kecil */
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

    p { color: #666; font-size: 1.1rem; margin-bottom: 40px; }

    /* --- CONTACT CARDS (TRANSFORMASI LIST) --- */
    
    /* Container List */
    .contact-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 30px;
        flex-wrap: wrap; /* Responsif */
    }

    /* Item Kartu */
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
    }

    /* Hover Effect */
    .contact-list li:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(75, 0, 209, 0.15);
    }

    /* --- AUTO ICONS CSS --- */
    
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

    /* Kartu 1: Email (Merah) */
    .contact-list li:nth-child(1) { border-bottom: 5px solid #EA4335; }
    .contact-list li:nth-child(1)::before {
        content: "\f0e0"; /* Envelope */
        background: -webkit-linear-gradient(45deg, #EA4335, #ff6b6b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Kartu 2: WhatsApp (Hijau) */
    .contact-list li:nth-child(2) { border-bottom: 5px solid #25D366; }
    .contact-list li:nth-child(2)::before {
        content: "\f232"; /* WhatsApp */
        font-family: "Font Awesome 6 Brands";
        background: -webkit-linear-gradient(45deg, #25D366, #128C7E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Kartu 3: Jam Layanan (Ungu) */
    .contact-list li:nth-child(3) { border-bottom: 5px solid #4B00D1; }
    .contact-list li:nth-child(3)::before {
        content: "\f017"; /* Clock */
    }

    /* Responsive */
    @media (max-width: 768px) {
        #contentPT { margin-left: 0; width: 100%; padding: 20px; }
        .contact-list { flex-direction: column; }
    }

</style>

<div id="contentPT">
    <h1>CS Contact</h1>
    <p>Hubungi admin pusat SIBETANG jika terdapat kendala teknis atau pertanyaan.</p>

    <div style="margin-top:20px;">
        <ul class="contact-list">
            <li>Email: helpdesk@sibetang.id</li>
            <li>WhatsApp: 0812-9999-8888</li>
            <li>Jam Layanan: 08.00 - 16.00 WIB</li>
        </ul>
    </div>
</div>