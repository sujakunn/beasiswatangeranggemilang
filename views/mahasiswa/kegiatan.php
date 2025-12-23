<?php include '../partials/sidebar_mahasiswa.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    /* --- GLOBAL THEME --- */
    body {
        font-family: 'Poppins', sans-serif;
        background: #F3E5F5; /* Background Ungu Muda */
        margin: 0;
        overflow-x: hidden;
    }

    /* --- CONTENT AREA (Sama dengan Dashboard) --- */
    .content {
        margin-left: 260px; /* Lebar Sidebar */
        padding: 40px;
        min-height: 100vh;
        transition: margin-left 0.4s ease;
        background: #F8F9FA; 
        border-top-left-radius: 30px;
        box-shadow: inset 10px 10px 30px rgba(0,0,0,0.02);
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

    p { color: #666; font-size: 1rem; margin-bottom: 30px; }

    h3 {
        color: #4B00D1;
        font-size: 1.2rem;
        margin-bottom: 20px;
        border-bottom: 2px solid #F0E6FF;
        padding-bottom: 10px;
    }

    /* --- BOX CONTAINER (CARD STYLE) --- */
    .box {
        background: #FFFFFF !important;
        padding: 30px !important;
        border-radius: 20px !important;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05) !important;
        margin-bottom: 30px !important;
        border: 1px solid rgba(0,0,0,0.02);
        transition: transform 0.3s ease;
    }

    .box:hover {
        box-shadow: 0 15px 40px rgba(75, 0, 209, 0.1) !important;
    }

    /* --- PROGRESS BAR --- */
    /* Container background overridden via CSS specificity */
    div[style*="background:#e5e7eb"] {
        background: #E1BEE7 !important; /* Ungu sangat muda */
        height: 15px !important; /* Lebih ramping */
        overflow: hidden;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
    }

    #progressBar {
        /* Gradient Ungu Dinamis */
        background: linear-gradient(90deg, #4B00D1, #9A00FF) !important;
        height: 100% !important;
        box-shadow: 0 0 10px rgba(154, 0, 255, 0.5);
    }

    #progressText {
        font-weight: 700;
        color: #4B00D1;
    }

    /* --- FORM INPUTS --- */
    label {
        font-weight: 600;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 5px;
        display: inline-block;
    }

    input[type="text"], 
    input[type="date"], 
    select {
        width: 100%;
        padding: 12px 15px !important;
        border: 2px solid #F0E6FF !important; /* Border Ungu Muda */
        border-radius: 10px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        outline: none;
    }

    input[type="text"]:focus, 
    input[type="date"]:focus, 
    select:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* File Input Styling */
    input[type="file"] {
        padding: 10px;
        background: #F0E6FF;
        border-radius: 10px;
        width: 100%;
        color: #4B00D1;
        cursor: pointer;
    }

    .small { color: #888; margin-top: 5px; display: block; }

    /* --- TABLE STYLING --- */
    .table-kegiatan {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-kegiatan th {
        background: #4B00D1 !important;
        color: #FFF !important;
        padding: 15px !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none !important;
    }

    .table-kegiatan td {
        padding: 15px !important;
        border-bottom: 1px solid #F0F0F0 !important;
        color: #555;
        vertical-align: middle;
    }

    .table-kegiatan tr:last-child td { border-bottom: none !important; }
    .table-kegiatan tr:hover td { background: #F9F5FF; }

    /* Link file di tabel */
    .table-kegiatan a {
        color: #9A00FF;
        text-decoration: none;
        font-weight: 600;
        border-bottom: 1px dashed #9A00FF;
    }
    .table-kegiatan a:hover { color: #4B00D1; border-style: solid; }

    /* --- BUTTONS --- */
    .btn {
        padding: 12px 25px !important;
        font-weight: 600;
        border-radius: 50px !important;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* Tombol Simpan (Blue jadi Ungu Gradient) */
    .btn-blue {
        background: linear-gradient(135deg, #4B00D1, #9A00FF) !important;
        color: white !important;
        border: none;
    }
    .btn-blue:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(154, 0, 255, 0.4) !important;
    }

    /* Tombol Hapus (Red jadi Merah Modern) */
    .btn-red {
        background: #fee2e2 !important; /* Merah sangat muda */
        color: #ef4444 !important;
        border: 1px solid #ef4444 !important;
        padding: 6px 15px !important;
        font-size: 0.85rem !important;
    }
    .btn-red:hover {
        background: #ef4444 !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3) !important;
    }

    /* Status Label di Ringkasan */
    #statusKegiatan {
        font-weight: 700;
        color: #ca8a04; /* Kuning gelap */
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; box-sizing: border-box; }
        .content.expanded { margin-left: 0; }
        div[style*="display:flex"] { flex-direction: column; gap: 15px !important; }
    }

</style>

<div id="content" class="content">

    <h1>Laporan Kegiatan</h1>
    <p>Laporkan kegiatan akademik, non-akademik, organisasi, atau kegiatan lainnya.</p>

    <div style="margin-top:20px; width:100%; background:#e5e7eb; height:20px; border-radius:10px;">
        <div id="progressBar" style="height:20px; width:0%; background:#16a34a; border-radius:10px; transition:0.3s;"></div>
    </div>
    <p>Progress: <span id="progressText">0%</span></p>

    <div class="box">
        <h3>Ringkasan Laporan Kegiatan</h3>

        <table class="table-kegiatan" width="100%">
            <tr>
                <th>Tahun</th>
                <th>Bulan</th>
                <th>Status Laporan</th>
            </tr>
            <tr>
                <td>2025</td>
                <td>Februari</td>
                <td id="statusKegiatan">Belum Lengkap</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <h3>Tambah Kegiatan</h3>

        <div style="display:flex; gap:20px; flex-wrap:wrap;">

            <div style="flex:1; min-width:260px;">
                <label>Nama Kegiatan</label><br>
                <input type="text" id="namaKegiatan" placeholder="Contoh: Seminar Nasional" style="width:100%; padding:8px;"><br><br>
            </div>

            <div style="flex:1; min-width:200px;">
                <label>Jenis Kegiatan</label><br>
                <select id="jenisKegiatan" style="width:100%; padding:8px;">
                    <option value="Akademik">Akademik</option>
                    <option value="Non-Akademik">Non-Akademik</option>
                    <option value="Organisasi">Organisasi</option>
                    <option value="Lainnya">Lainnya</option>
                </select><br><br>
            </div>

            <div style="flex:1; min-width:200px;">
                <label>Tanggal Pelaksanaan</label><br>
                <input type="date" id="tanggalKegiatan" style="width:100%; padding:8px;"><br><br>
            </div>

            <div style="flex:1; min-width:200px;">
                <label>Lokasi Kegiatan</label><br>
                <input type="text" id="lokasiKegiatan" placeholder="Contoh: Gedung Serbaguna" style="width:100%; padding:8px;"><br><br>
            </div>

            <div style="flex:1; min-width:220px;">
                <label>Dokumentasi Kegiatan</label><br>
                <input type="file" id="buktiKegiatan" accept=".jpg,.jpeg,.png,.pdf"><br>
                <small class="small">File akan tampil sebagai link.</small><br><br>
            </div>

        </div>

        <button class="btn btn-blue" onclick="tambahKegiatan()">Simpan Kegiatan</button>
    </div>

    <div class="box">
        <h3>Rekapitulasi Kegiatan</h3>

        <table id="rekapTable" width="100%" class="table-kegiatan">
            <tr>
                <th>Nama Kegiatan</th>
                <th>Jenis</th>
                <th>Tanggal</th>
                <th>Lokasi</th>
                <th>Bukti</th>
                <th>Aksi</th>
            </tr>
        </table>

    </div>

</div>

<script>
let jumlahKegiatan = 0;

// Fungsi tambah kegiatan
function tambahKegiatan() {
    const nama = document.getElementById("namaKegiatan").value.trim();
    const jenis = document.getElementById("jenisKegiatan").value;
    const tanggal = document.getElementById("tanggalKegiatan").value;
    const lokasi = document.getElementById("lokasiKegiatan").value.trim();
    const buktiInput = document.getElementById("buktiKegiatan");

    if (!nama || !tanggal || !lokasi || !buktiInput.files.length) {
        alert("Semua field wajib diisi!");
        return;
    }

    const file = buktiInput.files[0];
    const fileURL = URL.createObjectURL(file);
    const fileName = file.name;

    const table = document.getElementById("rekapTable");
    const row = table.insertRow(-1);

    row.insertCell(0).textContent = nama;
    row.insertCell(1).textContent = jenis;
    row.insertCell(2).textContent = tanggal;
    row.insertCell(3).textContent = lokasi;

    const buktiCell = row.insertCell(4);
    const link = document.createElement("a");
    link.href = fileURL;
    link.textContent = fileName;
    link.target = "_blank";
    buktiCell.appendChild(link);

    const aksiCell = row.insertCell(5);
    const deleteBtn = document.createElement("button");
    deleteBtn.className = "btn btn-red";
    deleteBtn.textContent = "Hapus";
    deleteBtn.onclick = function () {
        URL.revokeObjectURL(fileURL);
        table.deleteRow(row.rowIndex);
        jumlahKegiatan--;
        updateProgress();
    };
    aksiCell.appendChild(deleteBtn);

    jumlahKegiatan++;
    updateProgress();

    // Reset input
    document.getElementById("namaKegiatan").value = "";
    document.getElementById("lokasiKegiatan").value = "";
    document.getElementById("tanggalKegiatan").value = "";
    buktiInput.value = "";
}

// Progress otomatis
function updateProgress() {
    const percent = Math.min(jumlahKegiatan * 20, 100); // 5 kegiatan = 100%
    document.getElementById("progressBar").style.width = percent + "%";
    document.getElementById("progressText").innerText = percent + "%";

    document.getElementById("statusKegiatan").innerText =
        percent === 100 ? "Lengkap" : "Belum Lengkap";
    
    // Ubah warna teks status jika lengkap
    const statusElem = document.getElementById("statusKegiatan");
    if(percent === 100) {
        statusElem.style.color = "#16a34a"; // Hijau
    } else {
        statusElem.style.color = "#ca8a04"; // Kuning
    }
}

updateProgress();
</script>