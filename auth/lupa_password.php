<?php
require '../config/database.php';

$found = false;
$error = "";
$password = "";

if (isset($_POST['cek'])) {

    $email = $_POST['email'];

    $sql = "SELECT password FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result === false) {
        $error = "Query Error: " . $conn->error;
    } else {
        if ($result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $password = $data['password'];
            $found = true;
        } else {
            $error = "Email tidak ditemukan!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Lupa Password</title>
<style>
body { font-family: Arial; background:#f4f4f4; display:flex; justify-content:center; align-items:center; height:100vh; }
.box { width:350px; background:white; padding:25px; border-radius:8px; }
input { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
button { margin-top:15px; padding:10px; width:100%; border:none; background:#ff9800; color:white; font-size:16px; border-radius:5px; cursor:pointer; }
a { text-decoration:none; color:#007bff; }
</style>
</head>
<body>

<div class="box">
    <h2>Lupa Password</h2>

    <?php if ($error != "") echo "<p style='color:red'>$error</p>"; ?>

    <?php if ($found) { ?>
        
        <p>Password Anda adalah:</p>
        <p style="font-size:20px; font-weight:bold;"><?= $password ?></p>

        <a href="login.php">Kembali ke Login</a>

    <?php } else { ?>

        <form method="POST">
            <label>Masukkan Email Terdaftar</label>
            <input type="email" name="email" required>

            <button type="submit" name="cek">Cek Password</button>
        </form>

        <p style="margin-top:10px; text-align:center;">
            <a href="login.php">Kembali ke Login</a>
        </p>

    <?php } ?>

</div>

</body>
</html>
