<?php
session_start();
if($_SESSION['role'] != 'admin') die('Akses ditolak!');
?>
<h1>Dashboard Admin</h1>
<p>Kelola data mahasiswa, perguruan tinggi, dan pendaftaran beasiswa.</p>
<a href="../auth/logout.php" 
   style="padding:10px 15px; background:red; color:white; text-decoration:none; border-radius:5px;">
   Logout
</a>
