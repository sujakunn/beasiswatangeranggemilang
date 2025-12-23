<?php
$host = "localhost";
$user = "root"; // bawaan laragon
$pass = "";     // kosong bawaan laragon
$db   = "sibetang1"; // pastikan sama dengan nama database di phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

// cek error
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
