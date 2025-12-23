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

    p { color: #666; font-size: 1rem; margin-bottom: 30px; }

    h3 {
        color: #4B00D1;
        font-size: 1.2rem;
        margin-bottom: 20px;
        border-bottom: 2px solid #F0E6FF;
        padding-bottom: 10px;
    }

    /* --- CARD BOX STYLE --- */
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
    div[style*="background:#e5e7eb"] {
        background: #E1BEE7 !important;
        height: 15px !important;
        overflow: hidden;
        box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
        margin-top: 10px !important;
    }

    #progressBar {
        background: linear-gradient(90deg, #4B00D1, #9A00FF) !important;
        height: 100% !important;
        box-shadow: 0 0 10px rgba(154, 0, 255, 0.5);
    }

    #progressText {
        font-weight: 700;
        color: #4B00D1;
    }

    /* --- INPUTS & LABELS --- */
    label {
        font-weight: 600;
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 5px;
        display: inline-block;
        margin-top: 10px;
    }

    input[type="text"], 
    input[type="number"], 
    input[type="date"], 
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

    input:focus, 
    select:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* --- CUSTOM FILE INPUT (MAGIC PART) --- */
    /* 1. Styling Container (Area Upload) */
    input[type="file"] {
        width: 100% !important;
        padding: 12px !important; /* Space di dalam kotak */
        background: #F8F9FA;
        border: 2px dashed #9A00FF !important; /* Garis Putus-putus Ungu */
        border-radius: 12px !important;
        color: #666;
        cursor: pointer;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    input[type="file"]:hover {
        background: #F0E6FF; /* Background berubah saat hover */
        border-color: #4B00D1 !important;
    }

    /* 2. Styling Tombol "Choose File" itu sendiri */
    input[type="file"]::file-selector-button {
        margin-right: 20px;
        border: none;
        /* Gradient Ungu Keren */
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        padding: 10px 20px;
        border-radius: 50px; /* Tombol Bulat Kapsul */
        color: #fff;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.85rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 4px 10px rgba(75, 0, 209, 0.2);
    }

    /* Hover effect pada tombol kecilnya */
    input[type="file"]::file-selector-button:hover {
        transform: scale(1.05); /* Membesar sedikit */
        box-shadow: 0 6px 15px rgba(75, 0, 209, 0.4);
        background: linear-gradient(135deg, #3a00a1, #8000ff);
    }

    /* Fallback untuk browser Webkit lama (Chrome/Safari) */
    input[type="file"]::-webkit-file-upload-button {
        margin-right: 20px;
        border: none;
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        padding: 10px 20px;
        border-radius: 50px;
        color: #fff;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.85rem;
        box-shadow: 0 4px 10px rgba(75, 0, 209, 0.2);
    }


    /* --- TABLE STYLING --- */
    .table-lpj {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-lpj th {
        background: #4B00D1 !important;
        color: #FFF !important;
        padding: 15px !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        border: none !important;
        text-align: left;
    }

    .table-lpj td {
        padding: 15px !important;
        border-bottom: 1px solid #F0F0F0 !important;
        color: #555;
    }

    .table-lpj td:nth-child(3), 
    .table-lpj td:nth-child(4) {
        font-weight: 600;
        color: #333;
    }

    #statusDana {
        font-weight: 700;
        color: #ca8a04;
    }

    /* --- BUTTON STYLING (SIMPAN ITEM) --- */
    button {
        width: 100%;
        margin-top: 25px;
        /* Biru modern gradient untuk tombol aksi */
        background: linear-gradient(135deg, #0284c7, #38bdf8) !important;
        color: white !important;
        border: none !important;
        border-radius: 50px !important;
        padding: 14px !important;
        font-size: 1rem !important;
        font-weight: 600 !important;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(2, 132, 199, 0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .content { margin-left: 0; width: 100%; padding: 20px; }
        .content.expanded { margin-left: 0; }
        .box { padding: 20px !important; }
    }

</style>

<div id="content" class="content">

    <h1>Laporan Pertanggungjawaban (LPJ)</h1>
    <p>Upload LPJ Beasiswa Anda di halaman ini.</p>

    <div style="margin-top:20px; width:100%; background:#e5e7eb; height:20px; border-radius:10px;">
        <div id="progressBar" style="height:20px; width:0%; background:#16a34a; border-radius:10px; transition:0.3s;"></div>
    </div>
    <p style="margin-top:8px;">Progress: <span id="progressText">0%</span></p>

    <div class="box">
        <h3>Rekap Laporan Pertahun</h3>
        <table class="table-lpj" width="100%">
            <tr style="background:#f3f4f6;">
                <th>Tahun</th>
                <th>Total Dana Diterima</th>
                <th>Total Digunakan</th>
                <th>Sisa</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>2025</td>
                <td>Rp 6.000.000</td>
                <td id="totalDigunakan">Rp 0</td>
                <td id="sisaDana">Rp 6.000.000</td>
                <td id="statusDana">Belum Lengkap</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <h3>Tambah Item LPJ</h3>

        <label>Nama Barang</label><br>
        <input type="text" id="namaBarang" style="width:300px; padding:8px;"><br><br>

        <label>Bukti Transaksi</label><br>
        <input type="file" id="buktiTransaksi"><br><br>

        <label>Nominal (Rp)</label><br>
        <input type="number" id="nominal" style="width:200px; padding:8px;"><br><br>

        <label>Jenis Pembelian</label><br>
        <select id="jenis" style="width:200px; padding:8px;">
            <option>ATK</option>
            <option>Transportasi</option>
            <option>Konsumsi</option>
            <option>Lainnya</option>
        </select><br><br>

        <label>Tanggal Pembelian</label><br>
        <input type="date" id="tanggal" style="padding:8px;"><br><br>

        <button onclick="tambahItem()" style="padding:10px 20px; background:#0284c7; color:white; border:none; border-radius:5px;">
            Simpan Item
        </button>
    </div>

    <div class="box">
        <h3>Rekapitulasi Penggunaan Dana</h3>

        <table id="rekapTable" width="100%" class="table-lpj">
            <tr style="background:#f3f4f6;">
                <th>Nama Barang</th>
                <th>Nominal</th>
                <th>Jenis</th>
                <th>Tanggal</th>
            </tr>
        </table>
    </div>

</div>

<script>
let totalDigunakan = 0;
let totalDana = 6000000; // Bisa diubah sesuai database
let completedFields = 0;

// Fungsi Tambah Item LPJ
function tambahItem() {
    let nama = document.getElementById("namaBarang").value;
    let nominal = parseInt(document.getElementById("nominal").value);
    let jenis = document.getElementById("jenis").value;
    let tanggal = document.getElementById("tanggal").value;

    if (nama === "" || isNaN(nominal) || tanggal === "") {
        alert("Semua field wajib diisi!");
        return;
    }

    // Tambah ke rekap tabel
    let table = document.getElementById("rekapTable");
    let row = table.insertRow(-1);
    row.innerHTML = `
        <td>${nama}</td>
        <td>Rp ${nominal.toLocaleString()}</td>
        <td>${jenis}</td>
        <td>${tanggal}</td>
    `;

    totalDigunakan += nominal;
    document.getElementById("totalDigunakan").innerText = "Rp " + totalDigunakan.toLocaleString();

    let sisa = totalDana - totalDigunakan;
    document.getElementById("sisaDana").innerText = "Rp " + sisa.toLocaleString();

    document.getElementById("statusDana").innerText =
        sisa === 0 ? "Selesai" : "Belum Lengkap";
    
    // Ubah warna status jika selesai
    const statusElem = document.getElementById("statusDana");
    if(sisa === 0) {
        statusElem.style.color = "#16a34a"; // Hijau
        statusElem.innerText = "Lengkap (Dana Habis)";
    } else if (sisa < 0) {
        statusElem.style.color = "#ef4444"; // Merah
        statusElem.innerText = "Over Budget!";
    } else {
        statusElem.style.color = "#ca8a04"; // Kuning
    }

    updateProgress();
}

// PROGRESS BAR OTOMATIS berdasarkan jumlah item
function updateProgress() {
    let rows = document.getElementById("rekapTable").rows.length - 1; // minus header
    let progress = Math.min(rows * 20, 100); // misal 5 item = 100%

    document.getElementById("progressBar").style.width = progress + "%";
    document.getElementById("progressText").innerText = progress + "%";
}
</script>