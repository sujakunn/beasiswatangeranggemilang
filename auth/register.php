<?php
require '../config/database.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $telp = $_POST['telp'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek email/telepon sudah ada
    $cek = $conn->query("SELECT * FROM users WHERE email='$email' OR telp='$telp'");
    if ($cek->num_rows > 0) {
        $error = "Email atau nomor telepon sudah digunakan!";
    } else {
        $conn->query("INSERT INTO users (nama, telp, email, username, password, role)
                              VALUES ('$nama','$telp','$email','$username','$password','mahasiswa')");
        $success = "Registrasi berhasil! Silakan login.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- ANIMASI BACKGROUND DINAMIS --- */
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* --- GLOBAL STYLE --- */
        body { 
            font-family: 'Poppins', sans-serif; /* Ganti Arial jadi Poppins */
            /* Background Dinamis sesuai tema */
            background: linear-gradient(-45deg, #E1BEE7, #FFFFFF, #F3E5F5, #D1C4E9);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; /* Pakai min-height agar aman saat discroll */
            margin: 0;
            padding: 20px; /* Tambah padding agar tidak mepet di layar HP */
            box-sizing: border-box;
        }

        /* --- CONTAINER BOX --- */
        .box { 
            width: 420px; /* Sedikit diperlebar */
            background: #ffffff; 
            padding: 40px; 
            border-radius: 20px; /* Sudut membulat */
            /* Shadow Ungu Halus */
            box-shadow: 0 20px 50px rgba(75, 0, 209, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
        }

        /* Hiasan border atas ungu */
        .box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #4B00D1, #9A00FF);
        }

        /* --- HEADINGS --- */
        .box h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 30px;
            color: #4B00D1; /* Primary Purple */
            font-weight: 700;
            font-size: 26px;
        }

        /* --- LABELS & INPUTS --- */
        label {
            font-weight: 600;
            margin-top: 15px;
            display: block;
            color: #555;
            font-size: 14px;
        }

        input { 
            width: 100%; 
            padding: 12px 15px; 
            margin-top: 8px; 
            border-radius: 10px; 
            border: 2px solid #eee; 
            background: #fafafa;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-sizing: border-box; /* Agar padding tidak merusak lebar */
            transition: all 0.3s ease;
        }

        /* Efek Fokus Input */
        input:focus {
            border-color: #9A00FF;
            background: #fff;
            outline: none;
            box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
        }

        /* --- BUTTON --- */
        button { 
            margin-top: 30px; 
            padding: 12px; 
            width: 100%; 
            border: none; 
            /* Gradient Button Ungu (Ganti hijau #28a745) */
            background: linear-gradient(135deg, #4B00D1, #9A00FF);
            color: white; 
            font-size: 16px; 
            font-weight: 600;
            border-radius: 50px; 
            cursor: pointer; 
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(154, 0, 255, 0.3);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(154, 0, 255, 0.5);
            background: linear-gradient(135deg, #5800e1, #aa33ff);
        }

        /* --- ALERTS (ERROR & SUCCESS) --- */
        /* Mengubah teks biasa menjadi alert box */
        .error { 
            background: #ffebee;
            color: #c62828;
            text-align: center;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid #ffcdd2;
        }

        .success { 
            background: #e8f5e9;
            color: #2e7d32; 
            text-align: center; 
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid #c8e6c9;
        }

        /* --- LINK LOGIN --- */
        div[style*="text-align:center"] {
            margin-top: 25px !important;
        }

        a { 
            text-decoration: none; 
            color: #6A0DAD; /* Ungu sedang */
            font-weight: 600;
            font-size: 14px;
            transition: color 0.3s;
        }

        a:hover {
            color: #9A00FF;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="box">
<h2>Daftar Akun Baru</h2>

<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>

<form method="POST">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>No Telepon</label>
    <input type="text" name="telp" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" name="register">Daftar</button>
</form>

<div style="text-align:center; margin-top:10px;">
    <a href="login.php">Sudah punya akun? Login</a>
</div>
</div>

</body>
</html>