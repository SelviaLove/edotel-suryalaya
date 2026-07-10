<?php
session_start();
include 'config/koneksi.php';

$id_kamar = $_POST['id_kamar'];

// 1. Cek apakah ada field yang kosong
if (empty($_POST['check_in']) || empty($_POST['check_out']) || empty($_POST['NIK']) || empty($_POST['Alamat']) || empty($_POST['jumlah_tamu'])) {
    header("Location: form_booking.php?id_kamar=$id_kamar&error=Mohon lengkapi semua data form!");
    exit();
}

// 2. Validasi NIK harus 16 digit
$nik = $_POST['NIK'];
if (strlen($nik) !== 16 || !ctype_digit($nik)) {
    header("Location: form_booking.php?id_kamar=$id_kamar&error=NIK harus berjumlah 16 digit angka!");
    exit();
}

// 3. Jika lolos validasi, arahkan ke halaman review
// Anda bisa menyimpan data ke SESSION agar bisa dibaca di review_booking.php
$_SESSION['temp_booking'] = $_POST;
header("Location: review_booking.php?id_kamar=$id_kamar");
exit();