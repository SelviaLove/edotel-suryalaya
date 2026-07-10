<?php 
// Konfigurasi koneksi database
$server = 'localhost'; 
$user = 'root';
$pass = '';
$database = 'edotel';


$koneksi = mysqli_connect($server, $user, $pass, $database);

if(!$koneksi){
    die("koneksi gagal" . mysqli_connect_error());
}
?>
