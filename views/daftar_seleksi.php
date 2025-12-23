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

    /* --- HEADER TITLE --- */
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
        margin-bottom: 40px;
    }

    hr { display: none; } /* Sembunyikan garis bawaan */

    /* --- FORM PENCARIAN (CARD STYLE) --- */
    form {
        background: #FFFFFF;
        max-width: 800px;
        margin: 0 auto 40px auto;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(75, 0, 209, 0.1);
        border: 1px solid rgba(255,255,255,0.6);
        text-align: left; /* Reset alignment */
    }

    form label {
        font-weight: 600;
        color: #4B00D1;
        font-size: 0.95rem;
        display: block;
        margin-bottom: 8px;
    }

    /* Input & Select Styling */
    form select, 
    form input[type="text"] {
        width: 100%; /* Paksa lebar penuh agar rapi */
        padding: 12px 15px;
        border: 2px solid #F0E6FF; /* Border ungu muda */
        border-radius: 10px;
        background: #FAFAFA;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: #555;
        box-sizing: border-box; /* Agar padding tidak merusak layout */
        transition: all 0.3s ease;
        margin-bottom: 5px; /* Menggantikan fungsi <br> */
    }

    /* Focus Effect */
    form select:focus, 
    form input[type="text"]:focus {
        border-color: #9A00FF;
        background: #FFF;
        outline: none;
        box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
    }

    /* Tombol Cari */
    form button {
        width: 100%;
        margin-top: 10px;
        padding: 12px;
        border: none;
        background: linear-gradient(135deg, #4B00D1, #9A00FF);
        color: white;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(154, 0, 255, 0.3);
    }

    form button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(154, 0, 255, 0.5);
    }

    /* Sembunyikan <br> yang mengganggu layout form */
    form br { display: none; } 
    /* Kecuali jika br digunakan untuk spacing antar grup (agak tricky tanpa ubah HTML, tapi CSS grid/flex lebih baik jika boleh ubah HTML. Di sini kita main margin di input). */


    /* --- TABEL DATA (CLEAN GRID) --- */
    table {
        width: 100%; /* Full width container */
        max-width: 1100px;
        margin: 0 auto;
        border-collapse: separate; /* Penting untuk border-radius */
        border-spacing: 0;
        background: #FFFFFF;
        border-radius: 15px;
        overflow: hidden; /* Agar sudut tabel tumpul */
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: none; /* Reset border html attribute */
    }

    /* Table Header */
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
    th:first-child, td:first-child { text-align: center; width: 60px; }

    /* Table Body */
    td {
        padding: 15px;
        border-bottom: 1px solid #F0F0F0;
        color: #555;
        font-size: 0.95rem;
        border-right: none;
        border-left: none;
    }

    /* Zebra Striping & Hover */
    tr:nth-child(even) { background-color: #F9F9FC; }
    
    tr:hover td {
        background-color: #F0E6FF; /* Highlight Ungu Muda saat hover */
        color: #4B00D1;
        cursor: default;
    }

    /* Menghilangkan border HTML bawaan */
    table[border="1"] { border: none; }


    /* --- PAGINATION (BUTTON STYLE) --- */
    /* Target div pembungkus pagination (div setelah table) */
    table + br + div {
        text-align: center;
        margin-top: 30px;
        font-weight: 600;
        color: #ccc; /* Warna separator | */
    }

    table + br + div a {
        display: inline-block;
        padding: 10px 20px;
        background: #FFFFFF;
        color: #4B00D1;
        text-decoration: none;
        border-radius: 50px;
        margin: 0 5px;
        border: 2px solid #4B00D1;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    table + br + div a:hover {
        background: #4B00D1;
        color: #FFFFFF;
        box-shadow: 0 5px 15px rgba(75, 0, 209, 0.3);
    }
    
    /* Responsive Table Wrapper (Agar bisa scroll di HP) */
    @media (max-width: 768px) {
        table { display: block; overflow-x: auto; white-space: nowrap; }
    }

</style>

<h1>Daftar Seleksi Beasiswa</h1>
<p>Data mahasiswa yang mengikuti seleksi program beasiswa.</p>

<hr>

<form method="GET">
    <label>Cari Berdasarkan:</label><br>
    <select name="kategori" required>
        <option value="nama" <?php echo (($_GET['kategori'] ?? '') == 'nama') ? 'selected' : ''; ?>>Nama</option>
        <option value="nim" <?php echo (($_GET['kategori'] ?? '') == 'nim') ? 'selected' : ''; ?>>NIM</option>
        <option value="prodi" <?php echo (($_GET['kategori'] ?? '') == 'prodi') ? 'selected' : ''; ?>>Program Studi</option>
        <option value="universitas" <?php echo (($_GET['kategori'] ?? '') == 'universitas') ? 'selected' : ''; ?>>Perguruan Tinggi</option>
    </select>

    <br><br>

    <label>Kata Kunci:</label><br>
    <input type="text" name="keyword" placeholder="Masukkan kata kunci..." 
           value="<?php echo $_GET['keyword'] ?? ''; ?>" required>

    <br><br>

    <button type="submit">Cari Data</button>
</form>

<hr>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Perguruan Tinggi</th>
        <th>Program Studi</th>
    </tr>

    <?php
    // DATA DUMMY (BISA DIGANTI DATABASE NANTI)
    $data = [
        ["nama" => "Ahmad Fauzi", "nim" => "12345678", "universitas" => "Universitas Sultan Ageng Tirtayasa", "prodi" => "Teknik Informatika"],
        ["nama" => "Siti Rahma", "nim" => "87654321", "universitas" => "IPB University", "prodi" => "Agribisnis"],
        ["nama" => "Budi Santoso", "nim" => "11223344", "universitas" => "Swiss German University", "prodi" => "Software Engineering"],
    ];

    // FILTER PENCARIAN
    $kategori = $_GET['kategori'] ?? '';
    $keyword = strtolower($_GET['keyword'] ?? '');
    $no = 1;

    foreach ($data as $row) {
        if ($kategori && $keyword) {
            // buat lowercase untuk pencarian tanpa case-sensitive
            $value = strtolower($row[$kategori]);

            if (strpos($value, $keyword) === false) {
                continue; // skip jika tidak cocok
            }
        }

        echo "<tr>
                <td>{$no}</td>
                <td><strong>{$row['nama']}</strong></td>
                <td>{$row['nim']}</td>
                <td>{$row['universitas']}</td>
                <td>{$row['prodi']}</td>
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