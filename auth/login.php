<?php
session_start();
require '../config/database.php';

// Proses login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if ($query->num_rows > 0) {
        $data = $query->fetch_assoc();
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin')      header('Location: ../views/admin/dashboard_admin.php');
        elseif ($data['role'] == 'mahasiswa') header('Location: ../views/mahasiswa/dashboard_mahasiswa.php');
        elseif ($data['role'] == 'pt')     header('Location: ../views/perguruan_tinggi/dashboard_pt.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Sibetang</title>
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

        body {
            font-family: 'Poppins', sans-serif; /* Font Modern */
            /* Background Gradient Ungu Dinamis */
            background: linear-gradient(-45deg, #E1BEE7, #FFFFFF, #F3E5F5, #D1C4E9);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #444;
        }

        .login-box {
            background: #ffffff;
            width: 380px; /* Sedikit diperlebar agar lega */
            padding: 40px;
            border-radius: 20px; /* Sudut lebih membulat */
            /* Shadow Ungu Halus */
            box-shadow: 0 20px 50px rgba(75, 0, 209, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
        }
        
        /* Hiasan border atas ungu */
        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #4B00D1, #9A00FF);
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #4B00D1; /* Primary Purple */
            font-weight: 700;
            letter-spacing: -0.5px;
            font-size: 28px;
        }

        .login-box label {
            font-weight: 600;
            margin-top: 15px;
            display: block;
            color: #555;
            font-size: 14px;
        }

        .login-box input {
            width: 100%;
            padding: 12px 15px;
            margin-top: 8px;
            border-radius: 10px; /* Input membulat */
            border: 2px solid #eee;
            background: #fafafa;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-sizing: border-box; /* Agar padding tidak merusak lebar */
            transition: all 0.3s ease;
        }

        /* Efek saat input diklik */
        .login-box input:focus {
            border-color: #9A00FF; /* Border jadi ungu cerah */
            background: #fff;
            outline: none;
            box-shadow: 0 0 0 4px rgba(154, 0, 255, 0.1);
        }

        .btn-login {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            border: none;
            /* Gradient Button */
            background: linear-gradient(135deg, #4B00D1, #9A00FF);
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px; /* Tombol Kapsul */
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(154, 0, 255, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(154, 0, 255, 0.5);
            background: linear-gradient(135deg, #5800e1, #aa33ff);
        }

        .links {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
        }

        .links a {
            display: block;
            margin-top: 8px;
            color: #6A0DAD; /* Ungu sedang */
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }

        .links a:hover {
            color: #9A00FF;
            text-decoration: underline;
        }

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
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login Akun</h2>

    <?php if (!empty($error)) { ?>
        <p class="error"><?= $error; ?></p>
    <?php } ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn-login" type="submit" name="login">Login</button>

        <div class="links">
            <a href="../auth/lupa_password.php">Lupa Password?</a>
            <a href="register.php">Belum punya akun? <strong>Daftar</strong></a>
        </div>
    </form>
</div>

</body>
</html>