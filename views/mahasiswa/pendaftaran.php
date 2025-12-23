<?php include '../../views/partials/sidebar_mahasiswa.php'; ?>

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
        box-sizing: border-box; /* Agar padding tidak menambah lebar */
    }
    .content.expanded { margin-left: 80px; }

    /* --- TYPOGRAPHY --- */
    h1 {
        color: #4B00D1;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 20px;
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

    h3 {
        color: #4B00D1;
        font-size: 1.2rem;
        margin-top: 30px;
        margin-bottom: 20px;
        border-bottom: 2px solid #F0E6FF;
        padding-bottom: 10px;
    }

    /* --- FORM CONTAINER FULL WIDTH --- */
    form {
        background: #FFFFFF;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        border: 1px solid rgba(0,0,0,0.02);
        
        /* FIX: FULL WIDTH SAMPAI POJOK */
        max-width: 100% !important; 
        width: 100% !important;
        box-sizing: border-box;
    }

    /* --- PROGRESS BAR STYLING --- */
    div[style*="background:#ddd"] {
        background: #E1BEE7 !important;
        height: 20px !important;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        border: 1px solid rgba(255,255,255,0.5);
    }

    #progress-bar {
        background: linear-gradient(90deg, #4B00D1, #9A00FF) !important;
        box-shadow: 0 0 10px rgba(154, 0, 255, 0.5);
    }

    #progress-text {
        font-weight: 700 !important;
        color: #4B00D1;
        text-align: right;
        font-size: 0.9rem;
    }

    /* --- INPUTS & LABELS --- */
    label {
        font-weight: 600;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 8px;
        display: inline-block;
        margin-top: 15px;
    }

    /* Select, Text Input, Textarea */
    select, 
    input[type="text"], 
    textarea {
        /* Force Width 100% overriding inline styles */
        width: 100% !important; 
        padding: 14px 15px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 12px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        color: #444;
        transition: all 0.3s ease;
        outline: none;
        box-sizing: border-box;
    }

    select:focus, 
    input[type="text"]:focus, 
    textarea:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* --- CUSTOM FILE INPUT STYLING (THE TRICK) --- */
    input[type="file"] {
        width: 100% !important;
        padding: 10px !important;
        background: #F8F9FA; /* Background area */
        border: 2px dashed #9A00FF !important; /* Garis putus-putus ungu */
        border-radius: 12px;
        color: #666;
        cursor: pointer;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    input[type="file"]:hover {
        background: #F0E6FF; /* Highlight saat hover */
        border-color: #4B00D1 !important;
    }

    /* Styling tombol "Choose File" di dalam input */
    input[type="file"]::file-selector-button {
        margin-right: 20px;
        border: none;
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        padding: 10px 20px;
        border-radius: 50px;
        color: #fff;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        transition: background .2s ease-in-out;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    input[type="file"]::file-selector-button:hover {
        background: #3a00a1;
        transform: scale(1.05);
    }

    /* --- BUTTON STYLING --- */
    #submitBtn {
        width: 100%;
        margin-top: 30px;
        padding: 16px !important;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 50px !important;
        transition: all 0.3s ease;
        border: none !important; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    #submitBtn:disabled {
        background: #e0e0e0 !important;
        color: #888 !important;
        cursor: not-allowed !important;
        opacity: 0.8 !important;
        box-shadow: none;
    }

    #submitBtn:not(:disabled) {
        background: linear-gradient(135deg, #4B00D1, #9A00FF) !important;
        color: white !important;
        opacity: 1 !important;
        cursor: pointer !important;
        box-shadow: 0 4px 15px rgba(154, 0, 255, 0.3);
    }

    #submitBtn:not(:disabled):hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(154, 0, 255, 0.5);
        background: linear-gradient(135deg, #5800e1, #aa33ff) !important;
    }

    /* Hide HR and replace with margin/border logic */
    hr {
        border: 0;
        height: 1px;
        background: #F0E6FF;
        margin: 30px 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; padding: 20px; }
        .content.expanded { margin-left: 0; }
        form { padding: 25px; }
    }
</style>

<div id="content" class="content">
    <h1>Pendaftaran Beasiswa</h1>

    <div style="margin:20px 0;">
        <div style="background:#ddd; width:100%; height:20px; border-radius:10px;">
            <div id="progress-bar" style="width:0%; height:100%; background:#16a34a; border-radius:10px; transition:0.3s;"></div>
        </div>
        <p id="progress-text" style="margin-top:5px; font-weight:bold;">0% Kelengkapan</p>
    </div>

    <form id="formBeasiswa" method="POST" enctype="multipart/form-data">

        <label><b>Pilih Jenis Beasiswa</b></label><br>
        <select id="jenisBeasiswa" name="jenis_beasiswa" style="width:300px; padding:8px;">
            <option value="maba">Mahasiswa Baru</option>
            <option value="ongoing">On Going</option>
            <option value="skripsi">Skripsi</option>
        </select><br><br>

        <label><b>Perguruan Tinggi</b></label><br>
        <select name="kampus" style="width:300px; padding:8px;">
            <option>Universitas Sultan Ageng Tirtayasa</option>
            <option>IPB University</option>
            <option>Swiss German University</option>
        </select><br><br>

        <label><b>Program Studi</b></label><br>
        <input type="text" name="prodi" style="width:300px; padding:8px;"><br><br>

        <hr>

        <h3>Upload Berkas Persyaratan</h3>

        <label>DTKS / SKTM</label><br>
        <input type="file" class="berkas" id="dtks" required><br><br>

        <label>KTP</label><br>
        <input type="file" class="berkas" id="ktp" required><br><br>

        <label>Kartu Keluarga</label><br>
        <input type="file" class="berkas" id="kk" required><br><br>

        <label>KTM (Wajib untuk On Going / Skripsi)</label><br>
        <input type="file" class="berkas" id="ktm"><br><br>

        <label>Ijazah / SKL (Wajib untuk MABA)</label><br>
        <input type="file" class="berkas" id="ijazah"><br><br>

        <label>Surat Pernyataan</label><br>
        <input type="file" class="berkas" id="pernyataan" required><br><br>

        <label>Motivation Letter</label><br>
        <input type="file" class="berkas" id="motivation" required><br><br>

        <hr>

        <h3>Esai</h3>

        <label>Tujuan Kuliah</label><br>
        <textarea class="berkas" id="tujuan" rows="3" style="width:100%; padding:10px;"></textarea><br><br>

        <label>Motivasi Mengikuti Beasiswa</label><br>
        <textarea class="berkas" id="motivasi" rows="3" style="width:100%; padding:10px;"></textarea><br><br>

        <label>Feedback untuk Kabupaten Tangerang</label><br>
        <textarea class="berkas" id="feedback" rows="3" style="width:100%; padding:10px;"></textarea><br><br>

        <button id="submitBtn" disabled
            style="padding:10px 25px; background:#16a34a; color:white; border:none; border-radius:6px; opacity:0.4; cursor:not-allowed;">
            Ajukan Beasiswa
        </button>
    </form>
</div>

<script>
// Elemen
const jenis = document.getElementById("jenisBeasiswa");
const ktm = document.getElementById("ktm");
const ijazah = document.getElementById("ijazah");
const submitBtn = document.getElementById("submitBtn");
const allFields = document.querySelectorAll(".berkas");

// Validasi sesuai jenis beasiswa
function updateValidation() {
    if (jenis.value === "maba") {
        ijazah.required = true;
        ktm.required = false;
    } else {
        ktm.required = true;
        ijazah.required = false;
    }
}

// Progress Bar
function updateProgress() {
    let total = 10;
    let filled = 0;

    allFields.forEach(f => {
        if ((f.type === "file" && f.files.length > 0) ||
            (f.type === "textarea" && f.value.trim() !== "")) {
            filled++;
        }
    });

    let percent = Math.round((filled / total) * 100);

    document.getElementById("progress-bar").style.width = percent + "%";
    document.getElementById("progress-text").innerText = percent + "% Kelengkapan";

    if (percent === 100) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = "1";
        submitBtn.style.cursor = "pointer";
    } else {
        submitBtn.disabled = true;
        submitBtn.style.opacity = "0.4";
        submitBtn.style.cursor = "not-allowed";
    }
}

// Event Listener
jenis.addEventListener("change", () => {
    updateValidation();
    updateProgress();
});

allFields.forEach(f => {
    f.addEventListener("change", updateProgress);
    f.addEventListener("keyup", updateProgress);
});

// Init
updateValidation();
updateProgress();
</script>