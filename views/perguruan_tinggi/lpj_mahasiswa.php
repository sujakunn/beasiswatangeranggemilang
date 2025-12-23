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

    /* Class Expand untuk Maximize */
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

    p { color: #666; font-size: 1rem; margin-bottom: 30px; }

    /* --- SEARCH & FILTER SECTION --- */
    div[style*="display:flex; gap:10px"] {
        background: #FFFFFF;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.05);
        margin-bottom: 30px !important;
        border: 1px solid rgba(0,0,0,0.02);
        flex-wrap: wrap; 
    }

    /* Input Styling */
    #searchInput, #filterColumn {
        padding: 12px 15px !important;
        border: 2px solid #F0E6FF !important;
        border-radius: 10px !important;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        font-size: 0.95rem;
        outline: none;
        transition: all 0.3s;
    }

    #searchInput { flex: 1; min-width: 250px; }
    #filterColumn { min-width: 180px; cursor: pointer; }

    #searchInput:focus, #filterColumn:focus {
        border-color: #9A00FF !important;
        background: #FFF;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* --- TABLE STYLING --- */
    table {
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0;
        background: #FFFFFF;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none !important;
    }

    /* Header */
    thead {
        background: #4B00D1 !important;
        color: white !important;
    }

    th {
        padding: 18px 15px !important;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        border: none !important;
        font-weight: 600;
        text-align: left;
    }

    /* Body */
    td {
        padding: 15px !important;
        border-bottom: 1px solid #F0F0F0;
        color: #555;
        font-size: 0.95rem;
        vertical-align: middle;
    }

    tbody tr:nth-child(even) { background-color: #F9F9FC; }
    tbody tr:hover td { background-color: #F0E6FF !important; color: #4B00D1 !important; }

    /* --- STATUS BADGES --- */
    /* Target kolom status (ke-7) */
    td:nth-child(7) {
        font-weight: 600;
    }

    /* --- FILE LINK STYLING --- */
    td a {
        display: inline-block;
        padding: 6px 15px;
        background: #F3E5F5;
        color: #4B00D1;
        text-decoration: none;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s;
        border: 1px solid #E1BEE7;
    }

    td a:hover {
        background: #4B00D1;
        color: #FFF;
        box-shadow: 0 4px 10px rgba(75, 0, 209, 0.3);
    }

    /* Responsive */
    @media (max-width: 768px) {
        #contentPT { margin-left: 0; width: 100%; padding: 20px; }
        div[style*="display:flex; gap:10px"] { flex-direction: column; }
        #searchInput, #filterColumn { width: 100% !important; }
        table { display: block; overflow-x: auto; white-space: nowrap; }
    }

</style>

<div id="contentPT">
    <h1 style="margin-bottom:20px;">Rekapitulasi LPJ Mahasiswa</h1>
    <p style="margin-bottom:20px;">Daftar laporan pertanggungjawaban yang telah diunggah mahasiswa.</p>

    <div style="display:flex; gap:10px; margin-bottom:20px;">
        <input 
            type="text" 
            id="searchInput" 
            placeholder="Cari data LPJ..." 
        >

        <select id="filterColumn">
            <option value="all">Semua Kolom</option>
            <option value="0">Nama</option>
            <option value="1">NIM</option>
            <option value="2">Prodi</option>
            <option value="3">Fakultas</option>
            <option value="4">Kegiatan</option>
            <option value="5">Tanggal Upload</option>
            <option value="6">Status</option>
        </select>
    </div>

    <table id="dataTable" border="1" cellspacing="0" cellpadding="10">
            
        <thead style="background:#1e293b; color:white;">
            <tr>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Fakultas</th>
                <th>Kegiatan</th>
                <th>Tanggal Upload</th>
                <th>Status</th>
                <th>Berkas LPJ</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Dinda Putri</td>
                <td>210001</td>
                <td>Manajemen</td>
                <td>FEB</td>
                <td>Seminar Nasional</td>
                <td>12-01-2025</td>
                <td style="color:#16a34a;">Sudah Upload</td>
                <td><a href="/uploads/lpj/dinda_lpj.pdf" target="_blank">📄 Lihat LPJ</a></td>
            </tr>

            <tr>
                <td>Bagas Prakasa</td>
                <td>210002</td>
                <td>Teknik Informatika</td>
                <td>FTI</td>
                <td>Workshop Riset</td>
                <td>15-01-2025</td>
                <td style="color:#f97316;">Menunggu Verifikasi</td>
                <td><a href="/uploads/lpj/bagas_lpj.pdf" target="_blank">📄 Lihat LPJ</a></td>
            </tr>

            <tr>
                <td>Salsa Amelia</td>
                <td>210003</td>
                <td>Hukum</td>
                <td>FH</td>
                <td>Pengabdian Masyarakat</td>
                <td>18-01-2025</td>
                <td style="color:#ef4444;">Belum Upload</td>
                <td>-</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
// SEARCH FUNCTION
document.getElementById("searchInput").addEventListener("keyup", function() {
    let input = this.value.toLowerCase();
    let filterCol = document.getElementById("filterColumn").value;
    let table = document.getElementById("dataTable");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let visible = false;
        let tds = tr[i].getElementsByTagName("td");

        if (filterCol === "all") {
            for (let td of tds) {
                if (td.innerText.toLowerCase().includes(input)) {
                    visible = true;
                    break;
                }
            }
        } else {
            let td = tds[filterCol];
            if (td.innerText.toLowerCase().includes(input)) visible = true;
        }

        tr[i].style.display = visible ? "" : "none";
    }
});
</script>