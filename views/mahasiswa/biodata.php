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

    p { color: #666; font-size: 1rem; margin-bottom: 20px; }

    /* --- PROGRESS BAR FULL WIDTH --- */
    div[style*="width:60%"] {
        width: 100% !important; 
        background: #E1BEE7 !important;
        height: 20px !important;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        border: 1px solid rgba(255,255,255,0.5);
        margin: 25px 0 !important;
    }

    #progressBar {
        background: linear-gradient(90deg, #4B00D1, #9A00FF) !important;
        box-shadow: 0 0 10px rgba(154, 0, 255, 0.5);
        font-size: 12px !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* --- FORM CARD FULL WIDTH --- */
    #formBio {
        background: #FFFFFF;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        max-width: 100% !important; 
        width: 100% !important;
        border: 1px solid rgba(0,0,0,0.02);
        box-sizing: border-box;
    }

    /* --- INPUTS & LABELS --- */
    label {
        font-weight: 600;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 8px;
        display: inline-block;
        margin-top: 10px;
    }

    /* Style Umum Input */
    input[type="text"], 
    input[type="date"], 
    input[type="number"],
    select {
        width: 100% !important;
        padding: 12px 15px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 10px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        color: #444;
        transition: all 0.3s ease;
        outline: none;
        box-sizing: border-box;
    }

    /* Focus Effect */
    input:focus, 
    select:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }


    /* --- CUSTOM SELECT (DROPDOWN BERWARNA) --- */
    select {
        cursor: pointer;
        appearance: none; /* Hilangkan panah default jelek */
        /* Ganti dengan Panah SVG warna Ungu */
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%234B00D1%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
        background-repeat: no-repeat;
        background-position: right 15px top 50%;
        background-size: 12px auto;
        padding-right: 40px !important;
    }

    /* Opsi di dalam dropdown (Tergantung Browser) */
    option {
        color: #333;
        background: #fff;
        padding: 10px;
    }
    

    /* --- CUSTOM DATE INPUT (KALENDER BERWARNA) --- */
    input[type="date"] {
        cursor: text;
        color: #444;
        /* Magic Property: Mengubah warna highlight kalender pop-up jadi Ungu */
        accent-color: #4B00D1; 
    }

    /* Mengubah warna Ikon Kalender bawaan menjadi Ungu */
    input[type="date"]::-webkit-calendar-picker-indicator {
        /* Filter CSS untuk mengubah warna hitam -> ungu */
        filter: invert(13%) sepia(90%) saturate(5437%) hue-rotate(264deg) brightness(91%) contrast(118%);
        cursor: pointer;
        width: 20px;
        height: 20px;
        opacity: 0.8;
        transition: 0.3s;
    }

    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
        transform: scale(1.1);
    }


    /* --- BUTTON STYLING --- */
    button {
        width: 100%;
        background: linear-gradient(135deg, #4B00D1, #9A00FF) !important;
        color: white !important;
        border: none !important;
        border-radius: 50px !important;
        padding: 15px !important;
        font-size: 1rem !important;
        font-weight: 600 !important;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(154, 0, 255, 0.3);
        margin-top: 30px;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(154, 0, 255, 0.5);
        background: linear-gradient(135deg, #5800e1, #aa33ff) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; padding: 20px; }
        .content.expanded { margin-left: 0; }
        #formBio { padding: 25px; }
    }
</style>

<div id="content" class="content">
    <h1>Biodata Diri</h1>

    <div style="margin:15px 0; background:#e5e7eb; border-radius:10px; height:25px; width:60%;">
        <div id="progressBar" style="
            background:#22c55e; 
            height:100%; 
            width:0%; 
            border-radius:10px;
            text-align:center;
            color:white;
            font-weight:bold;
            transition:0.3s;">
            0%
        </div>
    </div>

    <p>Isi biodata Anda untuk melengkapi data beasiswa.</p>

    <form id="formBio" style="margin-top:20px; max-width:500px;">

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>Tempat Lahir</label><br>
        <input type="text" name="tempat_lahir" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>Tanggal Lahir</label><br>
        <input type="date" name="tanggal_lahir" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>Universitas</label><br>
        <input type="text" name="universitas" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>NIM</label><br>
        <input type="text" name="nim" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>NIK</label><br>
        <input type="text" name="nik" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>Fakultas</label><br>
        <input type="text" name="fakultas" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>Program Studi</label><br>
        <input type="text" name="prodi" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <label>Agama</label><br>
        <select name="agama" onchange="hitungProgress()" style="width:100%; padding:8px;">
            <option value="">-- Pilih Agama --</option>
            <option>Islam</option>
            <option>Kristen</option>
            <option>Katolik</option>
            <option>Hindu</option>
            <option>Buddha</option>
            <option>Konghucu</option>
        </select>
        <br><br>

        <label>Status Mahasiswa</label><br>
        <select name="status_mhs" id="status_mhs" onchange="ubahStatus(); hitungProgress();" style="width:100%; padding:8px;">
            <option value="">-- Pilih Status --</option>
            <option value="baru">Mahasiswa Baru</option>
            <option value="ongoing">On Going</option>
            <option value="skripsi">Skripsi</option>
        </select>
        <br><br>

        <div id="pendidikan_terakhir" style="display:none;">
            <label>Pendidikan Terakhir</label><br>
            <input type="text" name="pendidikan_terakhir" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>
        </div>

        <div id="semester_field" style="display:none;">
            <label>Semester</label><br>
            <input type="number" min="1" max="14" name="semester" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>
        </div>

        <label>No HP</label><br>
        <input type="text" name="hp" oninput="hitungProgress()" style="width:100%; padding:8px;"><br><br>

        <button style="padding:10px 20px; background:#2563eb; color:white; border:none; border-radius:5px;">
            Simpan Biodata
        </button>

    </form>
</div>

<script>
function ubahStatus() {
    let status = document.getElementById('status_mhs').value;
    let pendidikan = document.getElementById('pendidikan_terakhir');
    let semester = document.getElementById('semester_field');

    pendidikan.style.display = "none";
    semester.style.display = "none";

    if (status === "baru") {
        pendidikan.style.display = "block";
    } else if (status === "ongoing" || status === "skripsi") {
        semester.style.display = "block";
    }
}

// HITUNG PERSENTASE KELENGKAPAN
function hitungProgress() {
    const form = document.getElementById("formBio");
    const fields = [
        'nama','tempat_lahir','tanggal_lahir','universitas','nim','nik',
        'fakultas','prodi','agama','status_mhs','hp'
    ];

    let terisi = 0;
    let total = fields.length;

    fields.forEach(f => {
        if (form[f].value.trim() !== "") terisi++;
    });

    let status = form["status_mhs"].value;

    // Kondisi field tambahan
    if (status === "baru") {
        total++;
        if (form["pendidikan_terakhir"].value.trim() !== "") terisi++;
    } else if (status === "ongoing" || status === "skripsi") {
        total++;
        if (form["semester"].value.trim() !== "") terisi++;
    }

    let persen = Math.round((terisi / total) * 100);

    const bar = document.getElementById("progressBar");
    bar.style.width = persen + "%";
    bar.textContent = persen + "%";
}
</script>