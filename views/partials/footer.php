<style>
    /* --- GLOBAL FOOTER STYLE --- */
    footer {
        /* Menimpa background #222 jadi Gradient Mewah */
        background: linear-gradient(135deg, #1a0033 0%, #2e005c 100%) !important;
        color: #f0f0f0 !important;
        font-family: 'Poppins', sans-serif;
        /* Border atas ungu menyala */
        border-top: 5px solid #9A00FF !important;
        position: relative;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.2);
    }

    /* --- HEADINGS (H3) --- */
    footer h3 {
        color: #E1BEE7 !important; /* Ungu Muda */
        font-weight: 700 !important;
        font-size: 1.1rem !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        padding-bottom: 10px;
        display: inline-block;
    }

    /* Garis dekoratif di bawah judul */
    footer h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 40px;
        height: 3px;
        background: #9A00FF; /* Electric Purple */
        border-radius: 2px;
    }

    /* --- TEXT & CONTENT --- */
    /* Menargetkan teks alamat dan isi */
    footer div[style*="flex:1"] {
        font-size: 0.95rem !important;
        line-height: 1.8 !important;
        color: #ddd !important;
    }

    /* Highlight kata "Alamat Resmi:" */
    footer strong {
        color: #9A00FF !important;
        font-weight: 600;
    }

    /* --- LINKS --- */
    footer a {
        color: #fff !important;
        text-decoration: none !important;
        transition: all 0.3s ease;
        display: inline-block;
    }

    /* Efek Hover Link: Geser & Glow */
    footer a:hover {
        color: #D1C4E9 !important;
        text-shadow: 0 0 10px rgba(154, 0, 255, 0.6);
        transform: translateX(5px);
    }

    /* Menambahkan ikon panah kecil otomatis pada link */
    footer a[href^="http"]::before {
        content: '\f0c1'; /* Ikon Link FontAwesome */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        margin-right: 8px;
        font-size: 0.8rem;
        color: #9A00FF;
    }

    footer a[href^="mailto"]::before {
        content: '\f0e0'; /* Ikon Amplop */
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        margin-right: 8px;
        color: #9A00FF;
    }

    /* --- GARIS PEMBATAS (HR) --- */
    footer hr {
        border-top-color: rgba(255, 255, 255, 0.1) !important;
        margin: 25px auto !important;
    }

    /* --- COPYRIGHT --- */
    footer p[style*="text-align:center"] {
        opacity: 0.6;
        font-size: 0.85rem !important;
        letter-spacing: 0.5px;
    }

</style>

<footer style="
    background:#222; 
    color:#fff; 
    padding:25px 0 15px; 
    width:100%; 
    margin-top:40px;
">

    <div style="
        max-width:1100px; 
        margin:0 auto;
        padding:0 20px;
        display:flex; 
        justify-content:space-between; 
        flex-wrap:wrap; 
        gap:20px;
        font-size:14px;
        line-height:22px;
    ">

        <div style="flex:1; min-width:230px;">
            <h3 style="margin-bottom:8px; font-size:16px;">Beasiswa Tangerang Gemilang</h3>

            <strong>Alamat Resmi:</strong><br>
            Jl. H. Somawinata No.1, Kadu Agung,<br>
            Kec. Tigaraksa, Kabupaten Tangerang,<br>
            Banten 15119
        </div>

        <div style="flex:1; min-width:230px;">
            <h3 style="margin-bottom:8px; font-size:16px;">Link Resmi</h3>
            <a href="https://tangerangkab.go.id/" target="_blank" 
               style="color:#fff; text-decoration:none;">
                https://tangerangkab.go.id/
            </a>
        </div>

        <div style="flex:1; min-width:230px;">
            <h3 style="margin-bottom:8px; font-size:16px;">Helpdesk</h3>
            <p style="margin:4px 0;">Email: 
                <a href="mailto:helpdesk@sibetang.id" style="color:#fff;">helpdesk@sibetang.id</a>
            </p>
            <p style="margin:4px 0;">Telepon: 0812-3456-7890</p>
            <p style="margin:4px 0;">Jam Layanan: 08.00 - 16.00 WIB</p>
        </div>

    </div>

    <hr style="
        border:0; 
        border-top:1px solid #444; 
        margin:15px auto; 
        max-width:1100px;
    ">

    <p style="
        text-align:center; 
        margin:0; 
        padding-bottom:5px;
        font-size:13px;
    ">
        © 2025 Beasiswa Tangerang Gemilang — All Rights Reserved
    </p>

</footer>