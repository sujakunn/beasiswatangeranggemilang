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
        margin-bottom: 30px !important;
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
    }

    tbody tr:nth-child(even) { background-color: #F9F9FC; }
    tbody tr:hover td { background-color: #F0E6FF !important; color: #4B00D1 !important; }

    /* --- SPECIAL COLUMNS --- */
    /* Kolom Nominal (ke-7) */
    td:nth-child(7) {
        font-weight: 700;
        color: #333;
    }

    /* Kolom Status (Terakhir) - styling inline di HTML tapi diperkuat di sini */
    td:last-child {
        font-weight: 600;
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
    <h1 style="margin-bottom:20px;">Data Mahasiswa Penerima</h1>

    <div style="display:flex; gap:10px; margin-bottom:20px;">
        <input 
            type="text" 
            id="searchInput" 
            placeholder="Cari mahasiswa..." 
        >
        
        <select id="filterColumn">
            <option value="all">Semua Kolom</option>
            <option value="0">NIK</option>
            <option value="1">Nama</option>
            <option value="2">NIM</option>
            <option value="3">Prodi</option>
            <option value="4">Fakultas</option>
            <option value="5">IPK</option>
            <option value="6">Nominal</option>
            <option value="7">Status Penyaluran</option>
        </select>
    </div>

    <table id="dataTable" border="1" cellspacing="0" cellpadding="10">
            
        <thead style="background:#1e293b; color:white;">
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Fakultas</th>
                <th>IPK</th>
                <th>Nominal Beasiswa</th>
                <th>Status Penyaluran</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>320123450010</td>
                <td>Laras Sari</td>
                <td>190001</td>
                <td>Psikologi</td>
                <td>FP</td>
                <td>3.90</td>
                <td>Rp 7.500.000</td>
                <td style="color:#16a34a;">Cair</td> </tr>
            <tr>
                <td>320123450011</td>
                <td>Ilham Prakoso</td>
                <td>190002</td>
                <td>Teknik Sipil</td>
                <td>FT</td>
                <td>3.70</td>
                <td>Rp 7.500.000</td>
                <td style="color:#ef4444;">Belum Cair</td> </tr>
            <tr>
                <td>320123450012</td>
                <td>Nadia Putri</td>
                <td>190003</td>
                <td>Kedokteran</td>
                <td>FK</td>
                <td>3.85</td>
                <td>Rp 10.000.000</td>
                <td style="color:#f97316;">Proses Transfer</td> </tr>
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