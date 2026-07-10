<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "edotel_suryalaya";
$port = 3307; // sesuaikan dengan MySQL kamu

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
