<?php include 'partials/navbar.php'; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* --- BACKGROUND DINAMIS --- */
    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: #444;
        background: linear-gradient(-45deg, #E1BEE7, #FFFFFF, #F3E5F5, #D1C4E9);
        background-size: 400% 400%;
        animation: gradientBG 15s ease infinite;
        margin: 0;
        padding-bottom: 0;
    }

    /* --- HEADINGS --- */
    h1 {
        text-align: center;
        color: #4B00D1;
        font-weight: 800;
        font-size: 2.5rem;
        margin-top: 50px;
        margin-bottom: 10px;
        text-shadow: 0 2px 10px rgba(75, 0, 209, 0.1);
    }

    h1 + p {
        text-align: center;
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 50px;
    }

    /* Sub-heading (Logo Mitra) */
    h2 {
        text-align: center;
        color: #4B00D1;
        font-size: 1.5rem;
        margin-bottom: 30px;
        position: relative;
    }

    /* Hiasan garis di bawah H2 */
    h2::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: #9A00FF;
        margin: 10px auto 0 auto;
        border-radius: 2px;
    }

    hr { display: none; } /* Hide default lines */


    /* --- LOGO MITRA SECTION (GRID TILES) --- */
    /* Target div pembungkus logo (div setelah h2) */
    h2 + div {
        justify-content: center !important; /* Paksa tengah */
        gap: 30px !important;
        margin-bottom: 60px;
    }

    /* Styling Kotak Pembungkus Link Logo */
    h2 + div a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 160px; /* Ukuran kotak */
        height: 120px;
        background: #FFFFFF;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Efek membal */
        border: 2px solid transparent;
    }

    /* Styling Gambar Logo */
    h2 + div a img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
        filter: grayscale(100%); /* Hitam putih saat diam */
        opacity: 0.7;
        transition: all 0.4s ease;
    }

    /* Hover Effect pada Logo */
    h2 + div a:hover {
        transform: translateY(-10px); /* Naik ke atas */
        box-shadow: 0 20px 40px rgba(154, 0, 255, 0.2);
        border-color: #9A00FF; /* Border ungu muncul */
    }

    h2 + div a:hover img {
        filter: grayscale(0%); /* Warna asli muncul */
        opacity: 1;
        transform: scale(1.1); /* Zoom sedikit */
    }


    /* --- FORM PENCARIAN (CARD STYLE) --- */
    form {
        background: #FFFFFF;
        max-width: 800px;
        margin: 0 auto 50px auto;
        padding: 35px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.1);
        border: 1px solid rgba(255,255,255,0.6);
    }

    form label {
        font-weight: 600;
        color: #4B00D1;
        display: block;
        margin-bottom: 8px;
    }

    form select, 
    form input[type="text"] {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #F0E6FF;
        border-radius: 10px;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        box-sizing: border-box;
        margin-bottom: 15px; /* Gantikan <br> */
        transition: all 0.3s ease;
    }

    form select:focus, 
    form input[type="text"]:focus {
        border-color: #9A00FF;
        background: #FFF;
        outline: none;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    form button {
        width: 100%;
        padding: 14px;
        border: none;
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: white;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(154, 0, 255, 0.3);
        margin-top: 10px;
    }

    form button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(154, 0, 255, 0.5);
    }

    form br { display: none; }


    /* --- TABEL DATA (CLEAN GRID) --- */
    table {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        border-collapse: separate;
        border-spacing: 0;
        background: #FFFFFF;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: none;
    }

    th {
        background: #4B00D1;
        color: #FFFFFF;
        padding: 18px 15px;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 1px;
        font-weight: 600;
        border: none;
        text-align: left;
    }

    /* Kolom No Center */
    th:first-child, td:first-child { text-align: center; width: 50px; }

    td {
        padding: 15px;
        border-bottom: 1px solid #F0F0F0;
        color: #555;
        border-right: none;
        border-left: none;
    }

    /* Row Styling */
    tr:nth-child(even) { background-color: #F9F9FC; }
    
    tr:hover td {
        background-color: #F0E6FF;
        color: #4B00D1;
    }

    /* Styling Kolom Status */
    /* Kita gunakan nth-last-child(1) karena Status adalah kolom terakhir */
    td:last-child {
        font-weight: 700;
    }


    /* --- PAGINATION --- */
    table + br + div {
        text-align: center;
        margin-top: 40px;
        color: #ccc;
    }

    table + br + div a {
        display: inline-block;
        padding: 10px 25px;
        background: #FFFFFF;
        color: #4B00D1;
        text-decoration: none;
        border-radius: 50px;
        margin: 0 5px;
        border: 2px solid #4B00D1;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    table + br + div a:hover {
        background: #4B00D1;
        color: #FFFFFF;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.3);
    }
    
    /* Responsive Table */
    @media (max-width: 768px) {
        table { display: block; overflow-x: auto; white-space: nowrap; }
    }

</style>

<h1>Perguruan Tinggi Mitra</h1>
<p>Daftar universitas yang bekerja sama dalam program beasiswa Tangerang Gemilang.</p>

<hr>

<h2>Logo Mitra Perguruan Tinggi</h2>





<div style="display:flex; gap:20px; flex-wrap:wrap; align-items:center;">

    <a href="https://untirta.ac.id/" target="_blank">
        <img src="/sibetang1/assets/img/untirta.png" alt="Untirta" width="100" 
             style="transition:0.2s; cursor:pointer;">
    </a>

    <a href="https://www.ipb.ac.id/" target="_blank">
        <img src="/sibetang1/assets/img/ipb.png" alt="IPB" width="100"
             style="transition:0.2s; cursor:pointer;">
    </a>

    <a href="https://sgu.ac.id/" target="_blank">
        <img src="/sibetang1/assets/img/sgu.png" alt="SGU" width="100"
             style="transition:0.2s; cursor:pointer;">
    </a>

    <a href="https://unpam.ac.id/" target="_blank">
        <img src="/sibetang1/assets/img/unpam.png" alt="UNPAM" width="100"
             style="transition:0.2s; cursor:pointer;">
    </a>

</div>


<hr>

<form method="GET">
    <label>Cari Berdasarkan:</label><br>
    <select name="kategori" required>
        <option value="nama" <?php echo (($_GET['kategori'] ?? '') == 'nama') ? 'selected' : ''; ?>>Nama Perguruan Tinggi</option>
        <option value="prodi" <?php echo (($_GET['kategori'] ?? '') == 'prodi') ? 'selected' : ''; ?>>Jumlah Prodi</option>
        <option value="lokasi" <?php echo (($_GET['kategori'] ?? '') == 'lokasi') ? 'selected' : ''; ?>>Lokasi</option>
        <option value="status" <?php echo (($_GET['kategori'] ?? '') == 'status') ? 'selected' : ''; ?>>Status</option>
    </select>

    <br><br>

    <label>Kata Kunci:</label><br>
    <input type="text" name="keyword" placeholder="Masukkan kata kunci..." 
           value="<?php echo $_GET['keyword'] ?? ''; ?>" required>

    <br><br>

    <button type="submit">Cari Data Mitra</button>
</form>

<hr>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>No</th>
        <th>Nama Perguruan Tinggi</th>
        <th>Jumlah Prodi</th>
        <th>Lokasi</th>
        <th>Status</th>
    </tr>

    <?php
    // ==== DATA DUMMY UNTUK PERGURUAN TINGGI ====
    $pt = [
        ["nama" => "Universitas Sultan Ageng Tirtayasa", "prodi" => "35", "lokasi" => "Serang, Banten", "status" => "Negeri"],
        ["nama" => "IPB University", "prodi" => "45", "lokasi" => "Bogor, Jawa Barat", "status" => "Negeri"],
        ["nama" => "Swiss German University", "prodi" => "20", "lokasi" => "Tangerang, Banten", "status" => "Swasta"],
        ["nama" => "Universitas Pelita Harapan", "prodi" => "50", "lokasi" => "Tangerang, Banten", "status" => "Swasta"],
    ];

    // FILTER
    $kategori = $_GET['kategori'] ?? '';
    $keyword = strtolower($_GET['keyword'] ?? '');
    $no = 1;

    foreach ($pt as $row) {

        if ($kategori && $keyword !== "") {
            $value = strtolower($row[$kategori]);

            if (strpos($value, $keyword) === false) {
                continue; // skip jika tidak cocok
            }
        }

        echo "<tr>
                <td>{$no}</td>
                <td><strong>{$row['nama']}</strong></td>
                <td>{$row['prodi']} Program Studi</td>
                <td>{$row['lokasi']}</td>
                <td>{$row['status']}</td>
              </tr>";
        $no++;
    }
    ?>
</table>

<br>

<div>
    <a href="?page=1">Previous</a> |
    <a href="?page=2">Next</a>
</div>

<hr>

<?php include __DIR__ . '/partials/footer.php'; ?>